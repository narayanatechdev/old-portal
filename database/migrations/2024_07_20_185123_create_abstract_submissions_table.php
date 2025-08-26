<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAbstractSubmissionsTable extends Migration
{
    public function up()
    {
        Schema::create('abstract_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('registernumber');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('topic_congress_id');
            $table->unsignedBigInteger('theme_id');
            $table->unsignedBigInteger('mode_id');
            $table->string('abstract_title');
            $table->string('webpage')->nullable();
            $table->string('abstract_file'); // assuming file path will be stored
            $table->string('biography_file'); // assuming file path will be stored
            
            $table->Integer('status_id');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('event_id')->references('id')->on('events');
            // Add other foreign key constraints as needed
        });
    }

    public function down()
    {
        Schema::dropIfExists('abstract_submissions');
    }
}
