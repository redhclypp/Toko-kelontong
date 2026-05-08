<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStocksTable extends Migration
{
    public function up()
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // nama barang
            $table->string('category')->nullable();     // kategori
            $table->date('expired')->nullable();        // expired
            $table->bigInteger('purchase_price')->nullable(); // harga beli (stored as integer)
            $table->bigInteger('selling_price')->nullable();  // harga jual
            $table->integer('quantity')->default(0);    // jumlah stok
            $table->string('image')->nullable();        // path image (storage)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stocks');
    }
}
