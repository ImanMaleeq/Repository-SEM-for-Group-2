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
        Schema::create('inquiry', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->string('InquiryID', 16)->primary();
            $table->string('PublicID', 8);
            $table->string('InquiryTitle', 150);
            $table->text('InquiryDescription');
            $table->timestamp('SubmissionDate')->useCurrent()->useCurrentOnUpdate();
            $table->string('SubmissionStatus', 30)->default('Pending');
            $table->string('SubmissionLink', 255);
            $table->string('SubmissionEvidence', 255)->nullable();
            $table->enum('SubmissionCategory', ['Genuine', 'Non-Serious'])->nullable();
            $table->string('InquiryTopic', 50)->nullable();

            $table->foreign('PublicID')->references('PublicID')->on('publicuser')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiry');
    }
};
