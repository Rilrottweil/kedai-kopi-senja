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
       Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique();
        $table->foreignId('customer_id')->nullable()->constrained('users');
        $table->foreignId('cashier_id')->nullable()->constrained('users');
        $table->enum('source', ['kasir', 'apk']);
        $table->unsignedTinyInteger('table_number');
        $table->enum('payment_method', ['tunai', 'qris']);
        $table->enum('status', ['baru', 'diproses', 'selesai', 'batal'])->default('baru');
        $table->unsignedInteger('subtotal');
        $table->unsignedInteger('service');
        $table->unsignedInteger('tax');
        $table->unsignedInteger('total');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
