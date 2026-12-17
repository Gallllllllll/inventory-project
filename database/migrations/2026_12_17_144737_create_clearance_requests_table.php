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
        Schema::create('clearance_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_code')->unique();
            $table->string('nim');
            $table->string('student_name');
            $table->string('study_program');
            $table->string('phone');
            $table->string('email');
            $table->string('status')->default('pending'); // pending, issued, rejected
            $table->text('rejection_reason')->nullable();

            // diisi saat surat diterbitkan
            $table->string('letter_number')->nullable()->unique();
            $table->unsignedInteger('sequence')->nullable();
            $table->string('verification_code')->nullable()->unique();
            $table->dateTime('issued_at')->nullable();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('signer_name')->nullable();
            $table->string('signer_nip')->nullable();

            $table->timestamps();
            $table->index('nim');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clearance_requests');
    }
};
