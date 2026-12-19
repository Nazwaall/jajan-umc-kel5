<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUmkmTable extends Migration
{
    public function up()
    {
        Schema::create('umkm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            $table->string('business_name');
            $table->text('description')->nullable();
            $table->string('category');
            $table->text('address');
            $table->string('phone');
            $table->string('business_photo')->nullable();
            $table->string('operating_hours');
            $table->enum('opening_status', ['open', 'closed'])->default('open');
            $table->enum('verification_status', ['verified', 'pending', 'rejected'])->default('verified');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('umkm');
    }
}
