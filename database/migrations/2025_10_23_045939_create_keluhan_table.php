<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('keluhan', function (Blueprint $table) {
            $table->char('idkeluhan', 8)->primary();
            $table->datetime('tgl_keluhan')->nullable();
            $table->string('tujuan_keluhan', 15)->nullable();
            $table->tinyText('isi_keluhan')->nullable();
            $table->binary('lampiran')->nullable(); // mediumblob -> binary
            $table->string('status', 20)->default('Belum Direspons');
            $table->char('idpeng', 8)->nullable(); // Di .sql 'idpeng' varchar(15), tapi foreign key-nya ke char(8)

            $table->foreign('idpeng')->references('idpeng')->on('pengguna');
            // Tidak ada timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keluhan');
    }
};
