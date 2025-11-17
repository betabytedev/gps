<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->timestamp('converted_at')->nullable()->after('notes');
            $table->unsignedBigInteger('converted_by')->nullable()->after('converted_at');
            $table->unsignedBigInteger('converted_account_id')->nullable()->after('converted_by');
            $table->unsignedBigInteger('converted_contact_id')->nullable()->after('converted_account_id');
            $table->unsignedBigInteger('converted_deal_id')->nullable()->after('converted_contact_id');

            $table->foreign('converted_by')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('converted_account_id')->references('id')->on('crm_accounts')->onDelete('set null');
            $table->foreign('converted_contact_id')->references('id')->on('crm_contacts')->onDelete('set null');
            $table->foreign('converted_deal_id')->references('id')->on('crm_deals')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropForeign(['converted_by']);
            $table->dropForeign(['converted_account_id']);
            $table->dropForeign(['converted_contact_id']);
            $table->dropForeign(['converted_deal_id']);
            $table->dropColumn(['converted_at','converted_by','converted_account_id','converted_contact_id','converted_deal_id']);
        });
    }
};


