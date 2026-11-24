<?php

use App\Enums\ReportStatus;
use App\Enums\ReportType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_reports', function (Blueprint $table) {
            $table->id();

            // Pemilik laporan. Jika akun dihapus, laporannya ikut terhapus.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Kategori tidak boleh dihapus selama masih dipakai laporan.
            $table->foreignId('category_id')->constrained()->restrictOnDelete();

            // Lokasi memakai master data; detail bebas untuk keterangan tambahan.
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->string('location_detail', 150)->nullable();

            $table->string('type', 10)->default(ReportType::Lost->value);
            $table->string('title', 150);
            $table->text('description');

            // Data privat: ciri khusus, nomor seri, kontak. Tidak untuk publik.
            $table->text('private_details')->nullable();

            $table->date('incident_date');
            $table->string('photo_path', 255)->nullable();

            $table->string('status', 20)
                ->default(ReportStatus::PendingReview->value);

            // Diisi admin saat menolak laporan.
            $table->text('rejection_reason')->nullable();

            // Jejak moderasi.
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'type']);
            $table->index('incident_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_reports');
    }
};
