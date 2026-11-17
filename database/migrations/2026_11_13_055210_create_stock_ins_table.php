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
       Schema::create('stock_ins', function (Blueprint $table) {
        $table->id();
        $table->date('date');
        $table->foreignId('ingredient_id')->constrained();
        $table->decimal('quantity', 12, 3);
        $table->foreignId('created_by')->constrained('users');
        $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_ins');
    }
};
