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
   Schema::create('customer', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->nullable()->comment('Customer Name');
            $table->string('mobile', 255)->nullable()->comment('Mobile Number');
            $table->string('alternate_mobile', 255)->nullable()->comment('WhatsApp Number');
            $table->string('email', 255)->nullable()->unique()->default(null)->comment('Email');
            $table->string('address')->nullable()->comment('Address');
            $table->string('gst')->nullable()->comment('GST Number');
            $table->string('pancard')->nullable()->comment('PAN Card Number');
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->foreign('company_id')
                ->references('id')->on('company')
                ->onDelete('cascade')->comment('Company Name');
            $table->foreign('employee_id')
                ->references('id')->on('employees')
                ->onDelete('cascade');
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
        Schema::dropIfExists('customer');
    }
};
