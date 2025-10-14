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
        Schema::create('good_sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice')->unique();
            $table->unsignedBigInteger('good_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->integer('quantity');
            $table->decimal('total', 10, 2);
            $table->string('notes')->nullable();
            $table->string('status')->default('pending'); // pending, cancelled, on process, success, failed
            $table->timestamps();

            $table->foreign('good_id')->references('id')->on('goods');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('good_sales');
    }
};
