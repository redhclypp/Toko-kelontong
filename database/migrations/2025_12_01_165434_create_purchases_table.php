    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration {
        /**
         * Run the migrations.
         */
        public function up(): void
        {
            Schema::create('purchases', function (Blueprint $table) {
                $table->id();
                $table->foreignId('stock_id')->constrained('stocks')->onDelete('cascade');
                $table->integer('quantity');        // jumlah pembelian
                $table->bigInteger('purchase_price'); // harga beli per-unit
                $table->date('purchase_date');       // tanggal masuk
                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('purchases');
        }
    };
