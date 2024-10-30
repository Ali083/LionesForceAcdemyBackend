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
        Schema::create('course_buys', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->UnsignedBigInteger('course_id');
            $table->string('proof')->nullable();
            $table->bigInteger('payment')->default(0);
            $table->decimal('price', 10, 2)->default(0);
            $table->boolean('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_buys');
    }
};
