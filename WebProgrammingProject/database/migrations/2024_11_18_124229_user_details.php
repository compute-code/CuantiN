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
        //
        Schema::create('userdetails',function(Blueprint $table){
            $table->id('MainKey');
            $table->timestamps();
            $table->string('name');
            $table->string('email');
            $table->string('phonenumber');
            $table->string('password');
            $table->string('status');
            $table->string('joined_at');
            $table->primary('MainKey');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiledetails');
    }
};
