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
    Schema::create('abstract_submission_research_direction', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('abstract_submission_id');
        $table->unsignedBigInteger('research_direction_id');
        $table->timestamps();

        $table->foreign('abstract_submission_id')
              ->references('id')
              ->on('abstract_submissions')
              ->onDelete('cascade');
        
        $table->foreign('research_direction_id')
              ->references('id')
              ->on('research_directions')
              ->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abstract_submission_research_direction');
    }
};
