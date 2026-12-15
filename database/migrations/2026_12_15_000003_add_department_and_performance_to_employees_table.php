<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('department_id')
                ->nullable()
                ->after('jenis_kelamin')
                ->constrained('departments')
                ->nullOnDelete();
            $table->unsignedTinyInteger('skor_kinerja')->default(80)->after('gaji_pokok')->index();
            $table->string('catatan_kinerja', 255)->nullable()->after('skor_kinerja');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
            $table->dropColumn(['skor_kinerja', 'catatan_kinerja']);
        });
    }
};
