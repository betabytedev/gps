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
        Schema::create('general_ledgers', function (Blueprint $table) {
            $table->id();
            $table->string('serialNo');
            $table->date('txn_date')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_no')->nullable();
            $table->string('group_code')->nullable();
            $table->string('ledger_code')->nullable();
            $table->string('form_name')->nullable();
            $table->unsignedBigInteger('reference_no')->nullable();
            $table->unsignedBigInteger('product_code')->nullable();
            $table->enum('txn_type',['Dr','Cr'])->nullable();
            $table->decimal('txn_amount',20,4)->default(0);
            $table->enum('entryMode',['manual','automatic'])->default('manual');
            $table->string('narration')->nullable();
            $table->integer('updatedBy');
            $table->integer('financial_Id');
            $table->integer('branch_Id');
            $table->softDeletes();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_ledgers');
    }
};
