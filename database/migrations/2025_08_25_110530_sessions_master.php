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
        Schema::create('sessions_master', function (Blueprint $table) {
            $table->id();
            $table->date('startDate')->nullable();
            $table->date('endDate')->nullable();
            $table->string('status')->default(0);
            $table->enum('audit', ['yes', 'no'])->default('no');
            $table->unsignedBigInteger('updatedBy')->nullable();
            $table->boolean('is_delete')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions_master');
    }
};
