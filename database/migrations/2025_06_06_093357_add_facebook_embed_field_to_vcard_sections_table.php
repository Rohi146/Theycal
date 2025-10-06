<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vcard_sections', function (Blueprint $table) {
            $table->string('facebook_embed')->nullable()->after('insta_embed');
        });
    }

    public function down(): void
    {
        Schema::table('vcard_sections', function (Blueprint $table) {
            $table->dropColumn('facebook_embed');
        });
    }
};