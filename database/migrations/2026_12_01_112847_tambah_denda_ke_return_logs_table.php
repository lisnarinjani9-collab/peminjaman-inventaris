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
            Schema::table('return_logs', function (Blueprint $table) {
                $table->integer('denda')->default(0)->after('kondisi_kembali');
            });
        }

    public function down(): void
        {
            Schema::table('return_logs', function (Blueprint $table) {
                $table->dropColumn('denda');
            });
        }
};
