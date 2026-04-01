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
        Schema::create('student_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            // juz 1-30, gunakan integer 1..30
            $table->unsignedTinyInteger('juz');
            // halaman/ayat terakhir yang disetorkan
            $table->string('detail')->nullable();
            // jumlah halaman/ayat disetorkan (opsional)
            $table->unsignedSmallInteger('amount')->default(0);
            $table->date('date')->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            // Removed unique constraint to allow multiple progress records per student per juz
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_progress');
    }
};
