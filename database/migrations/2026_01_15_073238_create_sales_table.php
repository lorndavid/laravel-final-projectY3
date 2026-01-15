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
  Schema::create('sales', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();      // cashier :contentReference[oaicite:12]{index=12}
    $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete(); // member optional :contentReference[oaicite:13]{index=13}
    $table->string('invoice_number')->unique();                           // :contentReference[oaicite:14]{index=14}
    $table->decimal('total_amount', 12, 2);                               // subtotal :contentReference[oaicite:15]{index=15}
    $table->decimal('discount', 12, 2)->default(0);
    $table->decimal('tax', 12, 2)->default(0);
    $table->decimal('final_total', 12, 2);                                // :contentReference[oaicite:16]{index=16}
    $table->enum('payment_type', ['Cash', 'QR', 'Card'])->default('Cash'); // :contentReference[oaicite:17]{index=17}
    $table->timestamps();
  });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
