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
        Schema::create('komunitas_user', function (Blueprint $table) {
            $table->id();
            #table->foreignId('user_id')->constrained('users')->onDelete('cascade');

           #$table->foreignId('komunitas_id')->constrained('komunitas')->onDelete('cascade');
           $table->integer('user_id');
           $table->integer('komunitas_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komunitas_user');
    }
};
