<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facebook_embeds', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // Type of embed (e.g., Post or Video)
            $table->longText('embedtag')->nullable(); // HTML embed code
            $table->unsignedBigInteger('vcard_id');
            $table->timestamps();
            $table->foreign('vcard_id')->references('id')->on('vcards')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facebook_embeds');
    }
};