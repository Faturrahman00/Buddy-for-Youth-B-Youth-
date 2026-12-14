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
        Schema::create('siswa', function (Blueprint $table) {
            $table->id('id_siswa');
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('kata_sandi', 100);
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('sekolah', 100);
            $table->enum('kelas', ['Kelas 10', 'Kelas 11', 'Kelas 12']);
            $table->string('semester', 15)->nullable();
            
            // tambahan: tidak ada di ERD
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif'); // tambahan: tidak ada di ERD
            $table->unsignedBigInteger('no_telepon')->nullable(); // tambahan: tidak ada di ERD
            $table->rememberToken(); // tambahan: tidak ada di ERD
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
