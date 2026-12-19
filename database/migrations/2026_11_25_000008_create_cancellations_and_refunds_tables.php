<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCancellationsAndRefundsTables extends Migration
{
    public function up()
    {
        Schema::create('cancellation_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('requested_by')->constrained('users')->onDelete('cascade');
            $table->text('cancellation_reason');
            $table->enum('cancellation_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('seller_response')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->onDelete('cascade');
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('gateway_refund_id')->nullable();
            $table->decimal('refund_amount', 12, 2);
            $table->text('refund_reason');
            $table->enum('refund_status', [
                'Tidak Ada Refund',
                'Refund Menunggu',
                'Refund Diproses',
                'Refund Berhasil',
                'Refund Gagal'
            ])->default('Refund Menunggu');
            $table->timestamp('requested_at')->useCurrent();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('cancellation_requests');
    }
}
