<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('dynamic_vcards', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('vcard_id');
        $table->string('primary_color')->nullable();
        $table->string('back_color')->nullable();
        $table->string('back_seconds_color')->nullable();
        $table->string('button_text_color')->nullable();
        $table->string('text_label_color')->nullable();
        $table->string('text_description_color')->nullable();
        $table->string('cards_back')->nullable();
        $table->string('social_icon_color')->nullable();
        $table->boolean('sticky_bar')->default(0);
        $table->string('button_style')->nullable();

        // Add section names and orders dynamically
        for ($i = 1; $i <= 10; $i++) {
            $table->string("section_name_$i")->nullable();
            $table->integer("section_order_$i")->nullable();
        }

        $table->timestamps();

        $table->foreign('vcard_id')->references('id')->on('vcards')
            ->onUpdate('cascade')
            ->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dynamic_vcards');
    }
};
