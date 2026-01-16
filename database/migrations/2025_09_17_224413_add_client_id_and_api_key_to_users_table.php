<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddClientIdAndApiKeyToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('client_id', 255)->after('id'); // Добавляем client_id после id
            $table->string('api_key', 255)->after('client_id'); // Добавляем api_key после client_id
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['client_id', 'api_key']);
        });
    }
}