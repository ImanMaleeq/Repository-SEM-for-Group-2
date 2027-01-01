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
        Schema::create('inquiryprogress', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->string('StatusID', 16)->primary();
            $table->string('InquiryID', 16);
            $table->string('AgencyID', 8);
            $table->string('AssignmentID', 16);
            $table->timestamp('InvestigationBeginDate')->nullable();
            $table->string('VerificationStatus', 50)->nullable();
            $table->timestamp('VerificationDateTime')->nullable();
            $table->text('InvestigationDetails')->nullable();

            // ✅ New columns
            $table->string('InvestigationDoc', 255)->nullable();
            $table->enum('Notify', [
                'Further clarification needed',
                'Inquiry is completed',
                'Reassignment requested',
                ''
            ])->nullable();

            $table->foreign('InquiryID')->references('InquiryID')->on('inquiry')->onDelete('cascade');
            $table->foreign('AgencyID')->references('AgencyID')->on('agency')->onDelete('cascade');
            $table->foreign('AssignmentID')->references('AssignmentID')->on('inquiryassignment')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiryprogress');
    }
};
