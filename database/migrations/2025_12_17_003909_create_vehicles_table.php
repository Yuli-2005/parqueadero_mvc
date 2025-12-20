<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
{
    Schema::create('vehicles', function (Blueprint $table) {
        $table->id();
        $table->string('placa');
        $table->string('tipo');
        $table->string('dueno')->nullable();
        $table->text('observacion')->nullable();
        $table->timestamp('hora_entrada')->useCurrent(); 
        $table->timestamp('hora_salida')->nullable();    
        $table->boolean('esta_activo')->default(true);   
        $table->softDeletes(); 
        $table->timestamps();
    });
}

    
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};