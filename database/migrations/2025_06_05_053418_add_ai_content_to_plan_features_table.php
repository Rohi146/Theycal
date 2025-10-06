<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAiContentToPlanFeaturesTable extends Migration
{
    public function up()
    {
        Schema::table('plan_features', function (Blueprint $table) {
            $table->boolean('ai_content')->default(0)->after('dynamic_vcard');
        });
    }

    public function down()
    {
        Schema::table('plan_features', function (Blueprint $table) {
            $table->dropColumn('ai_content');
        });
    }
}