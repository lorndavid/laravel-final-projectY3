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
  Schema::create('sale_details', function (Blueprint $table) {
    $table->id();
    $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
    $table->foreignId('product_id')->constrained()->cascadeOnDelete();
    $table->unsignedInteger('qty');
    $table->decimal('price', 12, 2);      // price at moment :contentReference[oaicite:18]{index=18}
    $table->decimal('subtotal', 12, 2);   // qty * price :contentReference[oaicite:19]{index=19}
    $table->timestamps();

    $table->index(['sale_id', 'product_id']);
  });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_details');
    }
};
