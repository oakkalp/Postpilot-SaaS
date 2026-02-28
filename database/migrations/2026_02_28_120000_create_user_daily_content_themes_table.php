<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_daily_content_themes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('topic_prompt')->comment('Konu/konsept: köpeğim, golden retriever, güneş enerjisi paneli vb.');
            $table->string('reference_image_path', 500)->nullable()->comment('İsteğe bağlı referans görsel (örn. köpek fotoğrafı)');
            $table->time('post_time')->default('09:00');
            $table->string('post_type', 20)->default('story')->comment('story veya post');
            $table->boolean('is_active')->default(true);
            $table->date('last_posted_at')->nullable()->comment('Son paylaşım tarihi (aynı gün tekrar atmasın)');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_daily_content_themes');
    }
};
