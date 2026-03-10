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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('nomor_hp', 20);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('customer_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_customers');
            $table->enum('jenis_dokumen', ['KTP', 'KK', 'SIM', 'PASPOR']);
            $table->string('foto_dokumen');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_customers')
                ->references('id')
                ->on('customers')
                ->onDelete('cascade');
        });

        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tipe')->unique();
            $table->text('deskripsi')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('room_type_prices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_room_types');
            $table->enum('tipe_sewa', ['HARIAN', 'MINGGUAN', 'BULANAN', 'TAHUNAN']);
            $table->decimal('harga_dasar', 15, 2);
            $table->decimal('harga_tambahan_penghuni', 15, 2)->default(0);

            $table->foreign('id_room_types')
                ->references('id')
                ->on('room_types')
                ->onDelete('cascade');

            $table->unique(['id_room_types', 'tipe_sewa']);
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_kamar')->unique();
            $table->unsignedBigInteger('id_room_types');
            $table->unsignedInteger('maksimal_penghuni');
            $table->enum('status', ['TERSEDIA', 'TERISI', 'NONAKTIF'])->default('TERSEDIA');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_room_types')
                ->references('id')
                ->on('room_types')
                ->onDelete('restrict');
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_rooms');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('tipe_sewa', ['HARIAN', 'MINGGUAN', 'BULANAN', 'TAHUNAN']);
            $table->enum('status', ['DIBOOKING', 'CHECK_IN', 'SELESAI', 'DIBATALKAN'])->default('DIBOOKING');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_rooms')
                ->references('id')
                ->on('rooms')
                ->onDelete('restrict');

            $table->index(['id_rooms', 'tanggal_mulai', 'tanggal_selesai']);
        });

        Schema::create('booking_occupants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_bookings');
            $table->unsignedBigInteger('id_customers');

            $table->foreign('id_bookings')
                ->references('id')
                ->on('bookings')
                ->onDelete('cascade');

            $table->foreign('id_customers')
                ->references('id')
                ->on('customers')
                ->onDelete('cascade');

            $table->unique(['id_bookings', 'id_customers']);
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_bookings');
            $table->unsignedBigInteger('id_users');
            $table->decimal('total_harga', 15, 2);
            $table->decimal('jumlah_bayar', 15, 2);
            $table->decimal('jumlah_kembalian', 15, 2)->default(0);
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_bookings')
                ->references('id')
                ->on('bookings')
                ->onDelete('restrict');

            $table->foreign('id_users')
                ->references('id')
                ->on('users')
                ->onDelete('restrict');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_transactions');
            $table->dateTime('tanggal_pembayaran');
            $table->decimal('jumlah_dibayar', 15, 2);
            $table->enum('status_pembayaran', ['LUNAS'])->default('LUNAS');

            $table->foreign('id_transactions')
                ->references('id')
                ->on('transactions')
                ->onDelete('cascade');
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_users');
            $table->string('activity');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_users')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('booking_occupants');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('room_type_prices');
        Schema::dropIfExists('room_types');
        Schema::dropIfExists('customer_documents');
        Schema::dropIfExists('customers');
    }
};

