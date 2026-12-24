<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('tbl_classes')->restrictOnDelete();
            // Kosong untuk kegiatan yang bukan mapel, misalnya upacara
            $table->foreignId('subject_id')->nullable()->constrained('tbl_subjects')->restrictOnDelete();
            $table->string('activity', 50)->nullable();
            $table->unsignedTinyInteger('semester'); // 1 atau 2
            $table->unsignedTinyInteger('day'); // 1 = Senin sampai 6 = Sabtu
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('archived')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_schedules');
    }
};
