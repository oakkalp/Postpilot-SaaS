<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAiGeneratedImageUrlToPostsTable extends Migration
{
    /**
     * Sunucu CDN'e (örn. cdn.leonardo.ai) bağlanamadığında AI görsel URL'si burada saklanır;
     * önizleme tarayıcıdan bu URL ile gösterilir.
     */
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('ai_generated_image_url', 1024)->nullable()->after('ai_generated_image');
        });
    }

    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('ai_generated_image_url');
        });
    }
}
