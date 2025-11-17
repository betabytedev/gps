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
        Schema::create('installation_assignments', function (Blueprint $table) {
            $table->id();
            // customer and technician are users
            $table->unsignedBigInteger('customer_id')->index();
            $table->unsignedBigInteger('employee_id')->index();
            $table->unsignedBigInteger('product_id')->index();
            $table->unsignedBigInteger('assigned_by')->nullable()->index();
            $table->string('job_number')->nullable()->unique();
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->dateTime('scheduled_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // foreign keys (optional if you prefer)
            $table->foreign('customer_id')->references('id')->on('customer')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('assigned_by')->references('id')->on('employees')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installation_assignments');
    }
};
