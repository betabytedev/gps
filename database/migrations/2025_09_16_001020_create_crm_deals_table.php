<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_deals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id')->nullable();
            $table->unsignedBigInteger('contact_id')->nullable();
            $table->string('name');
            $table->unsignedBigInteger('stage_id')->nullable(); // map to crm_stages for simplicity
            $table->decimal('amount', 12, 2)->nullable();
            $table->date('close_date')->nullable();
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->timestamps();

            $table->foreign('account_id')->references('id')->on('crm_accounts')->onDelete('set null');
            $table->foreign('contact_id')->references('id')->on('crm_contacts')->onDelete('set null');
            $table->foreign('stage_id')->references('id')->on('lead_stages')->onDelete('set null');
            $table->foreign('owner_id')->references('id')->on('employees')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_deals');
    }
};


