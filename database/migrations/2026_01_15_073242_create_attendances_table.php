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
  Schema::create('attendances', function (Blueprint $table) {
    $table->id();
    $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
    $table->date('date');                 // :contentReference[oaicite:23]{index=23}
    $table->time('check_in')->nullable(); // :contentReference[oaicite:24]{index=24}
    $table->time('check_out')->nullable();// :contentReference[oaicite:25]{index=25}
    $table->enum('status', ['Present','Late','Permission'])->default('Present'); // :contentReference[oaicite:26]{index=26}
    $table->timestamps();

    $table->unique(['employee_id', 'date']);
  });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
