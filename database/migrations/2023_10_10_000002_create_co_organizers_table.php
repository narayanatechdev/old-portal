<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCoOrganizersTable extends Migration
{
    public function up()
    {
        Schema::create('co_organizers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->string('title', 10)->nullable();
            $table->string('first_name', 100)->nullable();
            $table->string('last_name', 100)->nullable();
            $table->string('affiliation', 200)->nullable();
            $table->string('address', 300)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('alt_email', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('co_organizers');
    }
}