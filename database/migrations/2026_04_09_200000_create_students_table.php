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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->json('admission_for')->nullable();
            $table->string('name');
            $table->string('father_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('cell')->nullable();
            $table->string('phone')->nullable();
            $table->text('current_address')->nullable();
            $table->string('source_of_income')->nullable();
            $table->unsignedInteger('total_fee')->default(0);
            $table->unsignedInteger('paid_fee')->default(0);
            $table->unsignedInteger('remaining_fee')->default(0);
            $table->json('academic_qualification')->nullable();
            $table->text('experience')->nullable();
            $table->json('documents')->nullable();
            $table->text('suggestion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
