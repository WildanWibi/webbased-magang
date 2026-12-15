<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('kode_project', 30)->unique();
            $table->string('nama_project', 140);
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->foreignId('pic_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->enum('status', ['Perencanaan', 'Ongoing', 'Done', 'Ditunda'])->default('Ongoing')->index();
            $table->unsignedTinyInteger('progres')->default(0);
            $table->date('tanggal_mulai');
            $table->date('target_selesai');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
