<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administrators', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();

            // Importante: el modelo usa cast 'password' => 'hashed', así que guarda hash aquí
            $table->string('password');

            // Rol simple según tu modelo (p.ej. 'admin', 'manager', etc.)
            $table->string('role')->default('admin');

            $table->rememberToken();
            $table->timestamps();

            // Si quieres borrado lógico, descomenta:
            // $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('administrators');
    }
};
