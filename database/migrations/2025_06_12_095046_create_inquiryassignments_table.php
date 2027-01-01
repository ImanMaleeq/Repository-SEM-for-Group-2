<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiryassignment', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->string('AssignmentID', 16)->primary();
            $table->string('AgencyID', 8);
            $table->string('mcmcID', 8);
            $table->string('InquiryID', 16);
            $table->timestamp('AssignDate')->nullable();
            $table->boolean('JurisdictionStatus')->nullable();
            $table->string('InquiryComment', 255)->nullable();
            $table->string('JurisdictionComment', 255)->nullable();

            $table->foreign('AgencyID')->references('AgencyID')->on('agency')->onDelete('cascade');
            $table->foreign('mcmcID')->references('mcmcID')->on('mcmc')->onDelete('cascade');
            $table->foreign('InquiryID')->references('InquiryID')->on('inquiry')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiryassignment');
    }
};
