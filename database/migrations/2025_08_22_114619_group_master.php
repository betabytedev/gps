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
        Schema::create('group_master', function (Blueprint $table) {
              $table->id();
            $table->string('name')->nullable();
            $table->string('groupCode')->nullable();
            $table->string('headName')->nullable();
            $table->string('type')->nullable();
            $table->enum('showVoucher', ['Yes', 'No'])->default('No');
            $table->boolean('status')->default(true);
            $table->unsignedBigInteger('updatedBy')->nullable();
            $table->enum('can_change', ['Yes', 'No'])->default('No');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_master');
    }
};
