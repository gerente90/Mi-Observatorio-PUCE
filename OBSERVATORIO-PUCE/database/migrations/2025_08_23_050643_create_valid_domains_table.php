<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateValidDomainsTable extends Migration
{
    public function up()
    {
        Schema::create('valid_domains', function (Blueprint $table) {
            $table->id();
            $table->string('domain')->unique();
            $table->boolean('is_valid');
            $table->timestamp('last_checked');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('valid_domains');
    }
}