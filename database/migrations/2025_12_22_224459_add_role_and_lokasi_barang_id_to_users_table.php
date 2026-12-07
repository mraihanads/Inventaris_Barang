<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('staf')->after('password');
            }

            if (!Schema::hasColumn('users', 'lokasi_barang_id')) {
                $table->foreignId('lokasi_barang_id')
                      ->nullable()
                      ->after('role')
                      ->constrained('lokasi_barang')
                      ->nullOnDelete();
            }

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'lokasi_barang_id')) {
                $table->dropForeign(['lokasi_barang_id']);
                $table->dropColumn('lokasi_barang_id');
            }

            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};
