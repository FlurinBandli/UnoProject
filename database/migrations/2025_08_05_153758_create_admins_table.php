<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
       /* Schema::table('users', function (Blueprint $table) {
            $table->string('games_played')->nullable()->change();
            $table->string('games_won')->nullable()->change();
        });*/
    }

    public function down()
    {
        /*Schema::table('users', function (Blueprint $table) {
            $table->string('games_won')->nullable(false)->change();
            $table->string('games_won')->nullable(false)->change();
        });*/
    }
};
