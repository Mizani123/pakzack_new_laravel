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
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // link ke users
            $table->string('name');        // nama penerima
            $table->string('phone');       // no telefon
            $table->text('address');       // alamat penghantaran
            $table->text('notes')->nullable(); // optional
            $table->longText('items'); // simpan senarai item JSON
            $table->decimal('total', 10, 2);   // jumlah keseluruhan
            $table->string('status')->default('menunggu'); // status order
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
