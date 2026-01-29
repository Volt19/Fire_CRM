<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained('contacts')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamp('scheduled_on');
            $table->timestamp('reminder_at')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['scheduled','done','cancelled'])->default('scheduled');
            $table->timestamps();

            $table->index('scheduled_on');
            $table->index('reminder_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('meetings');
    }
};