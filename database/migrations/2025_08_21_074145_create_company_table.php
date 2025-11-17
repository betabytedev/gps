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
        Schema::create('company', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Company Name');
            $table->bigInteger('type')->default(0)->comment('Type'); // use contants admin from config 'company[type]'
            $table->string('address')->nullable()->default(0)->comment('Address');
            $table->integer('pincode')->comment('Pin Code');
            $table->string('person_name')->comment('Person Name');
            $table->string('contact_number', 20)->nullable()->comment('Contact Number');
            // Bank Information Columns
            $table->string('account_holder_name')->nullable()->comment('Account Holder Name');
            $table->string('account_number')->nullable()->comment('Account Number');
            $table->string('bank_name')->nullable()->comment('Bank Name');
            $table->string('ifsc_code', 20)->nullable()->comment('IFSC Code');
            $table->string('branch_name')->nullable()->comment('Branch Name');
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
        Schema::dropIfExists('company');
    }
};
