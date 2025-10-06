<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSectionOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('section_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vcard_id')->constrained('vcards')->onDelete('cascade');
            $table->string('section_name');
            $table->integer('section_order');

            // Ensure no duplicate orders per vCard
            $table->unique(['vcard_id', 'section_order']);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('section_orders');
    }
}

