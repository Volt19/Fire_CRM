<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('deals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users');
            $table->string('title');
            $table->decimal('value', 12, 2)->unsigned();
            $table->enum('status', ['lead', 'qualified', 'proposal', 'won', 'lost'])->default('lead');
            //   $table->foreignId('current_stage_id')->nullable()->constrained('stages');

            $table->date('opened_at');
            $table->date('closed_at')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('deals');
    }
};
