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
        Schema::create('ledger_master', function (Blueprint $table) {
            $table->id('serialNo'); // Primary Key

            $table->string('name');
            $table->string('groupCode')->nullable();
            $table->string('ledgerCode')->nullable();

            $table->enum('type', ['CR', 'DR'])->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();

            $table->decimal('openingAmount', 15, 2)->default(0);
            $table->enum('openingType', ['CR', 'DR'])->nullable();

            $table->boolean('can_change')->default(true);
            $table->boolean('status')->default(0);

            $table->unsignedBigInteger('updatedBy')->nullable();
            $table->boolean('is_delete')->default(false);

            $table->timestamps(); // created_at & updated_at
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ledger_master');
    }
};
