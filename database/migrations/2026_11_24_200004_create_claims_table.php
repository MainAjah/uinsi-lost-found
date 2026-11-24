<?php

use App\Enums\ClaimStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();

            $table->foreignId('item_report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('claimant_id')->constrained('users')->cascadeOnDelete();

            // Alasan klaim (naratif) dan bukti kepemilikan. Keduanya privat.
            $table->text('claim_reason');
            $table->text('ownership_evidence');

            // Berkas bukti disimpan di disk privat, bukan disk publik.
            $table->string('evidence_file_path', 255)->nullable();

            $table->string('status', 20)->default(ClaimStatus::Submitted->value);

            // Wajib diisi admin saat menolak atau meminta informasi tambahan.
            $table->text('admin_note')->nullable();

            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            // Satu pengguna hanya boleh punya satu klaim per laporan.
            $table->unique(['item_report_id', 'claimant_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};
