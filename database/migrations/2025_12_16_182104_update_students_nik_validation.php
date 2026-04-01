<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First update all existing data with unique 10-digit NISN
        DB::table('students')->update([
            'nik' => DB::raw('LPAD(id, 10, "0")')
        ]);

        Schema::table('students', function (Blueprint $table) {
            // Drop existing unique constraint
            $table->dropUnique(['nik']);

            // Modify nik column to be exactly 10 digits
            $table->string('nik', 10)->change();

            // Add unique constraint back
            $table->unique('nik');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            //
        });
    }
};
