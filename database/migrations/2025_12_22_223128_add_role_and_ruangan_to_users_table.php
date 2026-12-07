<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {

            if (!Schema::hasColumn('users', 'lokasi_barang_id')) {
                $table->foreignId('lokasi_barang_id')
                    ->nullable()
                    ->constrained('lokasi_barang')
                    ->nullOnDelete();
            }

        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'lokasi_barang_id')) {
                $table->dropForeign(['lokasi_barang_id']);
                $table->dropColumn('lokasi_barang_id');
            }
        });
    }
};