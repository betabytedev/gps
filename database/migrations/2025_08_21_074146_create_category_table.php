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
        Schema::create('product_category', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('')->comment('Category Name');
            $table->unsignedBigInteger('parent_id')->nullable();
            // Self-referencing foreign key
            $table->foreign('parent_id')
                ->references('id')
                ->on('product_category')
                ->onDelete('cascade')->comment('Select Parent Category');
            $table->bigInteger('status')->default(1)->comment('Status');
            $table->softDeletes(); // adds 'deleted_at' column
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category');
    }
};
