<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // ID user yang login
            $table->string('email'); // Email yang digunakan login
            $table->timestamp('login_time'); // Waktu login
            $table->string('ip_address')->nullable(); // IP address
            $table->string('user_agent')->nullable(); // Browser info
            $table->enum('status', ['success', 'failed'])->default('success'); // Status login
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('posts');
    }
};