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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            // Relacionamentos (restrict: não apaga gastos ao remover usuário/categoria, preserva a auditoria)
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();

            // Recibo enviado e status da auditoria
            $table->string('receipt_path');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $table->text('rejection_reason')->nullable();

            // Dados extraídos pela IA
            $table->string('merchant_name')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->date('receipt_date')->nullable();
            $table->time('receipt_time')->nullable();
            $table->string('receipt_code')->nullable()->index(); // índice para detectar recibos duplicados
            $table->json('items_list')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
