<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQrImagenToEquiposTable extends Migration
{
    public function up()
    {
        Schema::table('equipos', function (Blueprint $table) {
            $table->text('qr_imagen')->nullable()->after('qr_code');
        });
    }

    public function down()
    {
        Schema::table('equipos', function (Blueprint $table) {
            $table->dropColumn('qr_imagen');
        });
    }
}