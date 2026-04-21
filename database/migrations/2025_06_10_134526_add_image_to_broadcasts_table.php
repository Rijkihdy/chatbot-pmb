<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageToBroadcastsTable extends Migration
{
    public function up()
    {
        Schema::table('broadcasts', function (Blueprint $table) {
            $table->string('image')->nullable(); // Kolom untuk menyimpan path gambar, nullable artinya bisa kosong
        });
    }

    public function down()
    {
        Schema::table('broadcasts', function (Blueprint $table) {
            $table->dropColumn('image'); // Menghapus kolom jika rollback
        });
    }
}
