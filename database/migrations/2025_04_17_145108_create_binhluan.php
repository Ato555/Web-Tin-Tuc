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
        Schema::create('binhluan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tin_id');
            $table->string('avatar')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->date('ngaydang');
            $table->text('noidung');
            $table->unsignedBigInteger('like')->default(0);
            $table->boolean('anHien')->default(true);
            $table->timestamps();

            $table->foreign('tin_id')->references('id')->on('tin')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('binhluan');
    }
};
