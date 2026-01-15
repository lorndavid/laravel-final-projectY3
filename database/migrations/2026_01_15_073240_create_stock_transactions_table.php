<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
  Schema::create('stock_transactions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('product_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete(); // only for stock in :contentReference[oaicite:20]{index=20}
    $table->enum('type', ['in','out','sale','return','broken']);                 // :contentReference[oaicite:21]{index=21}
    $table->unsignedInteger('qty');
    $table->date('date');
    $table->timestamps();

    $table->index(['type', 'date']);
  });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
