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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Employee Name');
            $table->string('code')->comment('Code');
            $table->string('password');
            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign('company_id')
                ->references('id')->on('company')
                ->onDelete('cascade');
            $table->string('mobile_number', 15)->nullable()->comment('Mobile');
            $table->string('email')->unique()->nullable()->comment('Email');
            $table->string('aadhar_pan_upload')->nullable()->comment('Adhaar or Pan');
            $table->string('kpi_target')->nullable()->comment('Kpi Target');
            $table->string('reporting_manager')->nullable()->comment('Reporting Manager');
            $table->string('role_id')->nullable()->comment('Role');
            $table->bigInteger('status')->default(1)->comment('Status');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
