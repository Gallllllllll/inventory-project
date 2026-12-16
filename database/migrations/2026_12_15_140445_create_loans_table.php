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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code')->unique();

            // identitas peminjam (guest, tanpa login)
            $table->string('borrower_name');
            $table->string('nim');
            $table->string('study_program');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            // data peminjaman
            $table->date('loan_date');
            $table->date('planned_return_date');
            $table->text('purpose');

            // alur persetujuan (dipakai BL-09 dan BL-10)
            $table->string('status')->default('pending'); // pending, approved, rejected, completed
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
