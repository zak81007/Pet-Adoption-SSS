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
        Schema::create('Pets', function (Blueprint $table){
            $table->id();
            $table->string('Name', 255);
            $table->string('Species', 255);
            $table->string('Breed', 100);
            $table->integer('Age');
            $table->string('Gender', 20);
            $table->Text('Description');
            $table->string('Image',255);
            $table->string('Adoption_Status', 255);
            $table->string('Adopted_By', 255);
            $table->date('Arrived_Here');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::DropIfExists('Pets');
    }
};
