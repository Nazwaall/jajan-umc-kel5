<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsAndDistributionsTables extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('gateway_transaction_id')->unique();
            $table->string('payment_method');
            $table->decimal('payment_amount', 12, 2);
            $table->string('payment_status')->default('Menunggu Pembayaran');
            $table->text('payment_instruction')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });

        Schema::create('payment_distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->onDelete('cascade');
            $table->enum('recipient_type', ['umkm', 'platform']);
            $table->unsignedBigInteger('recipient_id')->nullable(); // umkm_id or platform admin id
            $table->decimal('distribution_amount', 12, 2);
            $table->decimal('gateway_fee', 12, 2)->default(0);
            $table->enum('settlement_status', [
                'Menunggu Settlement',
                'Diproses',
                'Berhasil',
                'Gagal'
            ])->default('Menunggu Settlement');
            $table->timestamp('settled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_distributions');
        Schema::dropIfExists('payments');
    }
}
