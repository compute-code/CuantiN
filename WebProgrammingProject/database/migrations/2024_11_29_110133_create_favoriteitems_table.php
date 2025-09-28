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
        Schema::create('favoriteitems', function (Blueprint $table) {
            $table->id('MainKey');
            $table->timestamps();
            $table->string('imageurl');
            $table->string('foodname');
            $table->text("fooddescription");
            $table->primary('MainKey');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favoriteitems');
    }
};
