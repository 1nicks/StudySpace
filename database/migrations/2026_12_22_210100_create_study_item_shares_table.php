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
        Schema::create('study_item_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_item_id')->constrained()->restrictOnDelete();
            // Nulo quando não havia conta com o e-mail no momento do convite.
            $table->foreignId('user_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('email');
            $table->string('status', 20)->default('pending');
            $table->timestamp('invited_at');
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            $table->unique(['study_item_id', 'user_id']);
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_item_shares');
    }
};
