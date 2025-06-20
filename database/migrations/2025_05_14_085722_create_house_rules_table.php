<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('house_rules', function (Blueprint $table) {
            $table->id();
            $table->string("identifier");
            $table->string("name_en");
            $table->string("name_de");
            $table->string("description_en");
            $table->string("description_de");
            $table->boolean("enabled")->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('house_rules');
    }
};
