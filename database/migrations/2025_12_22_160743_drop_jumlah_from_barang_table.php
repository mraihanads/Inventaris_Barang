<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropJumlahFromBarangTable extends Migration
{
    public function up()
    {
        Schema::table('barang', function (Blueprint $table) {
            if (Schema::hasColumn('barang', 'jumlah')) {
                $table->dropColumn('jumlah');
            }
        });
    }

    public function down()
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->integer('jumlah')->nullable();
        });
    }
}
