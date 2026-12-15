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
        Schema::create('empleats', function (Blueprint $table) {
            $table->id();                                   // PK autoincremental
            $table->string('nom', 80);                      // NOT NULL, màxim 80
            $table->string('email')->unique();              // únic
            $table->enum('departament', ['VENDES', 'MAGATZEM', 'ADMINISTRACIO']);
            $table->unsignedTinyInteger('hores_setmanals')->default(40);
            $table->decimal('sou', 8, 2);
            $table->string('telefon', 15)->nullable();      // admet NULL
            $table->timestamps();                           // created_at i updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleats');
    }
};
