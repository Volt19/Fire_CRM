<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., 'Lead', 'Qualified', 'Proposal'
            $table->string('slug')->unique(); // e.g., 'lead', 'qualified', 'proposal'
            $table->enum('type', ['active', 'won', 'lost'])->default('active');
            $table->unsignedInteger('order_index')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stages');
    }
};
