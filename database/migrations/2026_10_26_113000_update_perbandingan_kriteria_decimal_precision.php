<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Perluas presisi desimal agar nilai resiprokal (mis. 1/9 ≈ 0.111111)
     * tersimpan akurat — dari (5,2) menjadi (10,6).
     */
    public function up(): void
    {
        Schema::table('perbandingan_kriteria', function (Blueprint $table) {
            $table->decimal('nilai_crisp', 10, 6)
                  ->comment('Nilai 1–9 atau resiprokal (mis. 0.333333 = 1/3)')
                  ->change();
            $table->decimal('nilai_fuzzy_l', 10, 6)
                  ->comment('Lower bound fuzzy triangular')
                  ->change();
            $table->decimal('nilai_fuzzy_m', 10, 6)
                  ->comment('Middle fuzzy triangular')
                  ->change();
            $table->decimal('nilai_fuzzy_u', 10, 6)
                  ->comment('Upper bound fuzzy triangular')
                  ->change();
        });
    }

    /**
     * Kembalikan ke presisi semula jika rollback diperlukan.
     */
    public function down(): void
    {
        Schema::table('perbandingan_kriteria', function (Blueprint $table) {
            $table->decimal('nilai_crisp', 5, 2)
                  ->comment('Nilai 1-9 dari expert')
                  ->change();
            $table->decimal('nilai_fuzzy_l', 5, 2)
                  ->comment('Lower bound fuzzy triangular')
                  ->change();
            $table->decimal('nilai_fuzzy_m', 5, 2)
                  ->comment('Middle fuzzy triangular')
                  ->change();
            $table->decimal('nilai_fuzzy_u', 5, 2)
                  ->comment('Upper bound fuzzy triangular')
                  ->change();
        });
    }
};
