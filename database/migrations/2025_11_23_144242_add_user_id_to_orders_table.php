<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserIdToOrdersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('orders', 'user_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id')
                      ->constrained('users')->nullOnDelete();
            });
        } else {
            // jika kolom ada, hanya pastikan foreign key ada (opsional)
            // Anda bisa menambahkan logika untuk menambahkan FK jika belum ada
        }
    }

    public function down()
    {
        if (Schema::hasColumn('orders', 'user_id')) {
            Schema::table('orders', function (Blueprint $table) {
                // drop foreign key terlebih dahulu jika ada (nama FK bisa berbeda)
                // contoh generic (jika nama FK otomatis, DB akan punya nama tersendiri)
                // $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            });
        }
    }
}
