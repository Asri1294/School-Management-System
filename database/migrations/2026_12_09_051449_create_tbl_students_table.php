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
        Schema::create('tbl_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()
                ->constrained('tbl_users')->nullOnDelete();
            $table->foreignId('class_id')
                ->constrained('tbl_classes')->restrictOnDelete();
            $table->string('nis', 20)->unique();
            $table->string('full_name', 100);
            $table->date('date_of_birth')->nullable();
            $table->enum('status', ['active', 'transferred'])->default('active');
            $table->string('photo')->nullable();
            $table->boolean('archived')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_students');
    }
};
