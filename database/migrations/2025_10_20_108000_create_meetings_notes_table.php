<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {
        Schema::create('meetings_notes', function (Blueprint $table) {
            $table->foreignId('meeting_id')->constrained('meetings')->cascadeOnDelete();
            $table->foreignId('note_id')->constrained('notes')-> cascadeOnDelete();
            $table->primary(['meeting_id', 'note_id']);
            $table->unique('note_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('meetings_notes');
    }
};