<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 30)->unique();
            $table->string('nama_lengkap', 120);
            $table->string('email', 120)->unique();
            $table->string('no_telepon', 25);
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('departemen', 60)->index();
            $table->string('jabatan', 80);
            $table->enum('status_kepegawaian', ['Tetap', 'Kontrak', 'Magang'])->default('Tetap')->index();
            $table->boolean('status_aktif')->default(true)->index();
            $table->date('tanggal_masuk');
            $table->unsignedBigInteger('gaji_pokok')->default(0);
            $table->text('alamat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
