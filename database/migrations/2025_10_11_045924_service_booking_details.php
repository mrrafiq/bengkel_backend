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
        Schema::create('service_booking_details', function (Blueprint $table){
            $table->id();
            $table->unsignedBigInteger('service_booking_id');
            $table->unsignedBigInteger('user_id'); // engineer and frontline admin can access this
            $table->string('activity'); // engineer and frontline admin can write the activity in this field
            $table->string('status')->default('pending'); // pending, confirmed, completed, cancelled
            $table->timestamps();
            $table->softDeletes();

            // foreign key constraints
            $table->foreign('service_booking_id')->references('id')->on('service_bookings')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_booking_details');
    }
};
