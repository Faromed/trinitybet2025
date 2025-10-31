<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Clé étrangère
            
            $table->enum('type', ['deposit', 'withdrawal']);
            $table->enum('method', ['auto', 'manual']);
            $table->decimal('amount', 10, 2);
            $table->string('target_xbet_id');
            
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'cancelled'])->default('pending');
            
            // Détails facultatifs
            $table->string('payment_ref')->nullable();
            $table->string('xbet_ref')->nullable();
            $table->string('withdrawal_code')->nullable();
            $table->text('admin_note')->nullable();
            $table->string('fedapay_id')->nullable()->after('amount');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};