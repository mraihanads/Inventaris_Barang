<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropHargaPerUnitFromBarangTable extends Migration
{
    public function up()
    {
        Schema::table('barang', function (Blueprint $table) {
            if (Schema::hasColumn('barang', 'harga_per_unit')) {
                $table->dropColumn('harga_per_unit');
            }
        });
    }

    public function down()
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->decimal('harga_per_unit', 15, 2)->nullable();
        });
    }
}
