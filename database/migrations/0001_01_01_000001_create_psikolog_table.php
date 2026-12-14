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
        Schema::create('psikolog', function (Blueprint $table) {
            $table->id('id_psikolog');
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('kata_sandi', 100);
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('no_sip', 50)->nullable()->unique();
            $table->string('pendidikan_terakhir', 150)->nullable();
            
            // tambahan: tidak ada di ERD
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif'); // tambahan: tidak ada di ERD
            $table->unsignedBigInteger('no_telepon')->nullable(); // tambahan: tidak ada di ERD
            $table->string('spesialisasi', 150)->nullable(); // tambahan: tidak ada di ERD
            $table->rememberToken(); // tambahan: tidak ada di ERD
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('psikolog');
    }
};
