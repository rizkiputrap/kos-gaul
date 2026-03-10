<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add new fields to bookings table
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('nama_pelanggan')->after('id_rooms');
            $table->string('no_hp', 20)->after('nama_pelanggan');
            $table->unsignedInteger('jumlah_penghuni')->default(1)->after('no_hp');
        });

        // Migrate existing data from customers to bookings
        // For bookings with multiple occupants, we'll take the first customer
        DB::statement("
            UPDATE bookings b
            INNER JOIN (
                SELECT 
                    bo.id_bookings,
                    MIN(c.nama) as nama,
                    MIN(c.nomor_hp) as nomor_hp,
                    COUNT(*) as occupant_count
                FROM booking_occupants bo
                INNER JOIN customers c ON bo.id_customers = c.id
                GROUP BY bo.id_bookings
            ) AS first_customer ON b.id = first_customer.id_bookings
            SET 
                b.nama_pelanggan = first_customer.nama,
                b.no_hp = first_customer.nomor_hp,
                b.jumlah_penghuni = first_customer.occupant_count
        ");

        // Drop foreign keys and tables
        Schema::dropIfExists('booking_occupants');
        Schema::dropIfExists('customer_documents');
        Schema::dropIfExists('customers');
    }

    public function down(): void
    {
        // Recreate customers table
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('nomor_hp', 20);
            $table->boolean('aktif')->default(true);
            $table->timestamp('created_at')->useCurrent();
        });

        // Recreate customer_documents table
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

        // Recreate booking_occupants table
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

        // Remove new fields from bookings
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['nama_pelanggan', 'no_hp', 'jumlah_penghuni']);
        });
    }
};
