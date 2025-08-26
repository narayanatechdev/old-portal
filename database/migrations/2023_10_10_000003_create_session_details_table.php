<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSessionDetailsTable extends Migration
{
    public function up()
    {
        Schema::create('session_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->string('conference', 150)->nullable();
            $table->string('mode', 50)->nullable();
            $table->string('session_title', 100)->nullable();
            $table->text('introduction')->nullable();
            $table->text('scope')->nullable();
            $table->text('topics')->nullable();
            $table->text('speakers')->nullable();
            $table->text('committee_members')->nullable();
            $table->text('sponsors')->nullable();
            $table->integer('expected_attendees')->nullable();
            $table->text('additional_comments')->nullable();
            $table->date('proposed_date')->nullable();
            $table->string('proposed_place', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('session_details');
    }
}