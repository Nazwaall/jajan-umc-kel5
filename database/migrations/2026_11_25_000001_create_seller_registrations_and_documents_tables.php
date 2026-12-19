<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerRegistrationsAndDocumentsTables extends Migration
{
    public function up()
    {
        Schema::create('seller_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('owner_name');
            $table->string('business_name');
            $table->string('business_category');
            $table->text('business_description');
            $table->text('business_address');
            $table->string('phone');
            $table->string('operating_hours');
            $table->string('business_photo')->nullable();
            $table->enum('registration_status', [
                'Menunggu Persetujuan',
                'Perlu Perbaikan',
                'Disetujui',
                'Ditolak'
            ])->default('Menunggu Persetujuan');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('business_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('seller_registrations')->onDelete('cascade');
            $table->string('document_type'); // e.g., NIB, KTP, Surat Izin Usaha, KTM
            $table->string('document_file');
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('business_documents');
        Schema::dropIfExists('seller_registrations');
    }
}
