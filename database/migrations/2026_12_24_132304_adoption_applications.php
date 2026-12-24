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
        Schema::create('Adoption_Application', function (Blueprint $table){
            $table->id();
            $table->foreignId('Pet_Id')->constrained('Pets');
            $table->foreignId('Adopter_Id')->constrained('Adopters');
            $table->boolean('Status');
            $table->string('Reason', 100);
            $table->timestamp('Date_Submitted')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::DropIfExists('Adoption_Application');
    }
};
