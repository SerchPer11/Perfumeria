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
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->integer('cantidad');
            $table->float('iva');
            $table->float('total');
            $table->date('fecha');
            $table->unsignedBigInteger('cliente_id');
            $table->unsignedBigInteger('carrito_id');
            $table->unsignedBigInteger('perfume_id');
            $table->foreign('cliente_id')->references('id')
                ->on('users')->onDelete('cascade');
            $table->foreign('carrito_id')->references('id')
                ->on('carritos')->onDelete('cascade');
            $table->foreign('perfume_id')->references('id')
                ->on('perfumes')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
