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
        Schema::create('perfumes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->nullable(false);
            $table->string('marca',50)->nullable(false);
            $table->enum('tipo', ['N','D','A'])->nullable(false);
            $table->enum('concentracion', ['EDT','EDP','P','EDC'])->nullable(false);
            $table->float('precio')->nullable(false);
            $table->enum('tamano', ['50','100','150','200'])->nullable(false);
            $table->integer('cantidad')->nullable(false);
            $table->string('imagen', 255)->nullable(false);
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfumes');
    }
};
