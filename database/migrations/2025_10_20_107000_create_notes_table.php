<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('author_id')->constrained('users');
            $table->string('template_name')->nullable();
            $table->text('content');
            $table->timestamps();

            $table->index('template_name');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('notes');
    }
};