<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddResponseTimeToChatbotLogsTable extends Migration
{
    public function up()
    {
        Schema::table('chatbot_logs', function (Blueprint $table) {
            // Menambahkan kolom response_time (dalam detik)
            $table->integer('response_time')->nullable()->after('answer');
        });
    }

    public function down()
    {
        Schema::table('chatbot_logs', function (Blueprint $table) {
            $table->dropColumn('response_time');
        });
    }
}
