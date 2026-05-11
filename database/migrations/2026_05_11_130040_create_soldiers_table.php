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
        Schema::create('soldiers', function (Blueprint $table) {
            $table->id();
            $table -> string("Nombre");
            $table -> string("Apellido");
            $table -> string("Grado");



           $table->unsignedBigInteger('armyCorp_id');
            $table->foreign('armyCorp_id')
                ->references('id')
                ->on('armyCorp')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->unsignedBigInteger('quarter_id');
            $table->foreign('quarter_id')
                ->references('id')
                ->on('quarter')
                ->onDelete('cascade')
                ->onUpdate('cascade');
                            
            $table->unsignedBigInteger('company_id');
            $table->foreign('company_id')
                ->references('id')
                ->on('company')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soldiers');
    }
};
