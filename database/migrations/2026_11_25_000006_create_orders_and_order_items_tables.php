<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersAndOrderItemsTables extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('umkm_id')->constrained('umkm')->onDelete('cascade');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('handling_fee', 12, 2)->default(0);
            $table->string('handling_fee_type')->default('fixed');
            $table->decimal('handling_fee_value', 10, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->enum('order_status', [
                'Menunggu Pembayaran',
                'Menunggu Konfirmasi',
                'Dikonfirmasi',
                'Sedang Diproses',
                'Siap Diambil',
                'Menunggu Konfirmasi Pembeli',
                'Selesai',
                'Ditolak',
                'Menunggu Persetujuan Pembatalan',
                'Dibatalkan'
            ])->default('Menunggu Pembayaran');
            $table->enum('payment_status', [
                'Menunggu Pembayaran',
                'Menunggu Konfirmasi',
                'Berhasil',
                'Gagal',
                'Kedaluwarsa',
                'Refund Menunggu',
                'Refund Diproses',
                'Refund Berhasil',
                'Refund Gagal'
            ])->default('Menunggu Pembayaran');
            $table->string('payment_method')->default('QRIS');
            $table->string('pickup_time');
            $table->text('buyer_note')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->string('cancellation_status')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('set null');
            $table->string('product_name_snapshot');
            $table->decimal('price_snapshot', 12, 2);
            $table->integer('quantity');
            $table->decimal('item_subtotal', 12, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
}
