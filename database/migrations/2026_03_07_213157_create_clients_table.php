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
        Schema::create('clients', function (Blueprint $table) {
                $table->id();
                // Relación: Si se borra el usuario (agente), se borran sus registros de clientes
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->string('email')->nullable();
                $table->string('phone');
                $table->string('address')->nullable();
                $table->enum('id_type', ['venezolano', 'extranjero', 'pasaporte', 'otros'])->default('venezolano');
                $table->string('id_number')->nullable();
                $table->enum('client_type', ['buyer', 'tenant', 'both'])->default('buyer');
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
