<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_activities', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // call, task, meeting, email
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->unsignedBigInteger('account_id')->nullable();
            $table->unsignedBigInteger('contact_id')->nullable();
            $table->unsignedBigInteger('deal_id')->nullable();
            $table->text('subject')->nullable();
            $table->text('notes')->nullable();
            $table->dateTime('due_at')->nullable();
            $table->string('status')->nullable(); // open, done
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('account_id')->references('id')->on('crm_accounts')->onDelete('set null');
            $table->foreign('contact_id')->references('id')->on('crm_contacts')->onDelete('set null');
            $table->foreign('deal_id')->references('id')->on('crm_deals')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_activities');
    }
};


