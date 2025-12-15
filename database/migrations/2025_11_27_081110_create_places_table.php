<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('places', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->enum('type', ['cafe', 'restaurant']);
        $table->string('address');
        $table->string('open_hours');
        $table->decimal('rating', 2, 1)->default(4.5);
        $table->string('image_url')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
