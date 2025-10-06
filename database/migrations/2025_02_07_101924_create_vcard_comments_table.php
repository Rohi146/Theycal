<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVcardCommentsTable extends Migration
{
    public function up()
    {
        Schema::create('vcard_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vcard_id')->constrained()->onDelete('cascade');
            $table->text('comment');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vcard_comments');
    }
}
