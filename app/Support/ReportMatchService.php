<?php

namespace App\Support;

use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Models\ItemReport;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Menghitung rekomendasi *kemungkinan* kecocokan antara laporan `lost` dan `found`
 * menggunakan aturan deterministik sederhana (tanpa AI/ML maupun image recognition).
 *
 * Aturan bobot skor (maksimal 100 poin):
 * 1. Kategori sama (`category_id`)                : +35 poin
 * 2. Lokasi sama (`location_id`)                  : +25 poin
 * 3. Kecocokan kata kunci dari nama barang        : hingga +25 poin
 *    (kata >= 3 huruf pada `title` sumber dicocokkan ke `title` & `description` kandidat)
 * 4. Kedekatan tanggal kejadian (`incident_date`) :
 *    - selisih <= 3 hari  : +15 poin
 *    - selisih <= 7 hari  : +10 poin
 *    - selisih <= 14 hari : +5 poin
 *
 * Hanya kandidat berstatus `published` dengan jenis berlawanan dan skor >= 25
 * yang dikembalikan. Hasil ini bersifat indikatif, bukan kepastian kecocokan.
 */
final class ReportMatchService
{
    private const MIN_SCORE = 25;

    /**
     * @return Collection<int, array{report: ItemReport, score: int, reasons: array<int, string>}>
     */
    public function recommendFor(ItemReport $source, int $limit = 5): Collection
    {
        $oppositeType = $source->type === ReportType::Lost
            ? ReportType::Found
            : ReportType::Lost;

        $candidates = ItemReport::query()
        ->with(['category', 'location'])
        ->where('type', $oppositeType->value)
        ->where('status', ReportStatus::Published->value)
        ->where('category_id', $source->category_id)
        ->whereKeyNot($source->getKey())
        ->latest('incident_date')
        ->limit(100)
        ->get();

        $sourceKeywords = $this->extractKeywords($source->title);

        return $candidates
            ->map(function (ItemReport $candidate) use ($source, $sourceKeywords): array {
                $score = 0;
                $reasons = [];

                if ($candidate->category_id === $source->category_id) {
                    $score += 35;
                    $reasons[] = __('Kategori sama');
                }

                if ($candidate->location_id === $source->location_id) {
                    $score += 25;
                    $reasons[] = __('Lokasi sama');
                }

                if ($sourceKeywords !== []) {
                    $haystack = Str::lower($candidate->title.' '.$candidate->description);
                    $matched = array_filter(
                        $sourceKeywords,
                        fn (string $word): bool => str_contains($haystack, $word),
                    );

                    if ($matched !== []) {
                        $keywordScore = (int) round(25 * (count($matched) / count($sourceKeywords)));
                        $score += $keywordScore;
                        $reasons[] = __('Kata kunci cocok');
                    }
                }

                if ($source->incident_date && $candidate->incident_date) {
                    $daysDiff = abs((int) $source->incident_date->diffInDays($candidate->incident_date));
                    $dateScore = match (true) {
                        $daysDiff <= 3 => 15,
                        $daysDiff <= 7 => 10,
                        $daysDiff <= 14 => 5,
                        default => 0,
                    };

                    if ($dateScore > 0) {
                        $score += $dateScore;
                        $reasons[] = __('Tanggal berdekatan');
                    }
                }

                return [
                    'report' => $candidate,
                    'score' => $score,
                    'reasons' => $reasons,
                ];
            })
            ->filter(fn (array $item): bool => $item['score'] >= self::MIN_SCORE)
            ->sortByDesc('score')
            ->take($limit)
            ->values();
    }

    /**
     * @return array<int, string>
     */
    private function extractKeywords(string $text): array
    {
        $tokens = preg_split('/[^\p{L}\p{N}]+/u', Str::lower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $filtered = array_filter($tokens, fn (string $token): bool => mb_strlen($token) >= 3);

        return array_values(array_unique($filtered));
    }
}
