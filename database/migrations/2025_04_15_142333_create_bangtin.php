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
        Schema::create('tin', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('img');
            $table->date('ngaydang');
            $table->text('noidung');
            $table->text('tomtat');
            $table->string('slug')->unique();
            $table->unsignedBigInteger('loaitin_id');
            $table->boolean('anHien')->default(true);
            $table->integer('slxem')->default(0);
            $table->integer('slbinhluan')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('loaitin_id')->references('id')->on('loaitin')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bangtin');
    }
};
