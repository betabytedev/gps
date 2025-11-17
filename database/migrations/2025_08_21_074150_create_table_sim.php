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
         Schema::create('sim', function (Blueprint $table) {
            $table->id();
            $table->string('sim_number')->unique();
            $table->string('operator_name');
            $table->string('imei_number')->nullable();
            $table->string('activation_date')->unique()->nullable();
            $table->date('expiry_date')->nullable();
            $table->bigInteger('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sim');
    }
};
