<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table): void {
            $table->unsignedBigInteger('serial_no')->nullable()->after('id');
            $table->string('student_code')->nullable()->after('serial_no');
            $table->string('cnic', 50)->nullable()->after('father_name');
            $table->string('photo_path')->nullable()->after('cnic');
        });

        $students = DB::table('students')->orderBy('id')->get(['id']);
        $serial = 1;

        foreach ($students as $student) {
            DB::table('students')
                ->where('id', $student->id)
                ->update([
                    'serial_no' => $serial,
                    'student_code' => 'STD-' . str_pad((string) $serial, 4, '0', STR_PAD_LEFT),
                ]);

            $serial++;
        }

        Schema::table('students', function (Blueprint $table): void {
            $table->unique('serial_no');
            $table->unique('student_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table): void {
            $table->dropUnique(['serial_no']);
            $table->dropUnique(['student_code']);
            $table->dropColumn(['serial_no', 'student_code', 'cnic', 'photo_path']);
        });
    }
};
