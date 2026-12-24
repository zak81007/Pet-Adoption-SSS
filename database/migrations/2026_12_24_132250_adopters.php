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
        Schema::create('Adopters', function (Blueprint $table){
            $table->id();
            $table->string('Name', 100);
            $table->string('Email', 100);
            $table->string('Phone', 8);
            $table->string('Address', 150);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::DropIfExists('Adopters');
    }
};
