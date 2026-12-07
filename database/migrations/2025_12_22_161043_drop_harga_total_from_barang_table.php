<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropHargaTotalFromBarangTable extends Migration
{
    public function up()
    {
        Schema::table('barang', function (Blueprint $table) {
            if (Schema::hasColumn('barang', 'harga_total')) {
                $table->dropColumn('harga_total');
            }
        });
    }

    public function down()
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->decimal('harga_total', 15, 2)->nullable();
        });
    }
}
