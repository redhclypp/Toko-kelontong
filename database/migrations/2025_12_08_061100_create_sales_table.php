<?php
// database/migrations/xxxx_create_sales_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_id')->constrained('stocks')->onDelete('cascade');
            $table->integer('quantity');        // jumlah terjual
            $table->bigInteger('selling_price'); // harga jual per-unit
            $table->date('sale_date');          // tanggal jual
            $table->timestamps();
        });

        // Fix purchases migration (tambah total_price)
        Schema::table('purchases', function (Blueprint $table) {
            $table->bigInteger('total_price')->default(0); // total = quantity * purchase_price
        });
    }

    public function down(): void {
        Schema::dropIfExists('sales');
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('total_price');
        });
    }
};