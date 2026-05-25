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



           $table->unsignedBigInteger('army_corp_id');
            $table->foreign('army_corp_id')
                ->references('id')
                ->on('army_corps')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->unsignedBigInteger('quarter_id');
            $table->foreign('quarter_id')
                ->references('id')
                ->on('quarters')
                ->onDelete('cascade')
                ->onUpdate('cascade');
                            
            $table->unsignedBigInteger('company_id');
            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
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
