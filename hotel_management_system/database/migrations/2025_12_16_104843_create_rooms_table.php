<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number', 20)->unique();
            $table->string('room_type', 50); // Single, Double, Suite, Deluxe
            $table->decimal('price_per_night', 10, 2);
            $table->integer('max_guests')->default(2);
            $table->text('description')->nullable();
            $table->string('status', 20)->default('available'); // available, booked, maintenance
            $table->timestamps();
            
            $table->index('status');
            $table->index('room_type');
            $table->index(['status','room_type']);
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rooms');
    }
};
