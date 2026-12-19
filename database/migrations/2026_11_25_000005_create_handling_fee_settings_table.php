<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHandlingFeeSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('handling_fee_settings', function (Blueprint $table) {
            $table->id();
            $table->enum('fee_type', ['fixed', 'percentage'])->default('fixed');
            $table->decimal('fee_value', 10, 2)->default(2000.00); // Rp 2.000 or 4%
            $table->boolean('is_active')->default(true);
            $table->timestamp('effective_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('handling_fee_settings');
    }
}
