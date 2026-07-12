<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_items', function (Blueprint $table) {
            $table->id();
            $table->string('outlet_name');
            $table->enum('platform', ['News Website', 'Facebook', 'YouTube', 'X', 'TikTok', 'Other']);
            $table->enum('source_type', ['Article', 'Social Media Post', 'Video', 'Comment Section']);

            $table->enum('region', [
                'NCR', 'CAR', 'Region I', 'Region II', 'Region III', 'Region IV-A',
                'MIMAROPA', 'Region V', 'Region VI', 'Region VII', 'Region VIII',
                'Region IX', 'Region X', 'Region XI', 'Region XII', 'Region XIII', 'BARMM',
            ]);
            $table->string('region_code');
            $table->string('province')->nullable();
            $table->string('province_code')->nullable();
            $table->string('city')->nullable();
            $table->string('city_code')->nullable();

            $table->string('title');
            $table->string('author')->nullable();
            $table->text('url');
            $table->date('published_at');
            $table->date('encoded_at');

            $table->enum('topic', ['VP Sara Impeachment', 'Flood Control', 'Both Issues', 'Other']);
            $table->enum('sentiment', ['Positive', 'Negative', 'Neutral', 'Mixed']);

            $table->text('summary');
            $table->text('public_reaction_summary')->nullable();
            $table->json('key_narratives')->nullable();
            $table->text('regional_observation')->nullable();
            $table->text('analyst_notes')->nullable();
            $table->text('recommended_response')->nullable();

            // Engagement — Facebook reaction breakdown
            $table->unsignedBigInteger('reactions_like')->nullable();
            $table->unsignedBigInteger('reactions_love')->nullable();
            $table->unsignedBigInteger('reactions_haha')->nullable();
            $table->unsignedBigInteger('reactions_wow')->nullable();
            $table->unsignedBigInteger('reactions_angry')->nullable();
            $table->unsignedBigInteger('comments')->nullable();
            $table->unsignedBigInteger('shares')->nullable();
            $table->unsignedBigInteger('views')->nullable();
            $table->date('engagement_checked_at')->nullable();

            $table->enum('status', ['Draft', 'For Review', 'Needs Revision', 'Approved', 'Published', 'Archived'])->default('Draft');

            $table->string('encoded_by');
            $table->string('reviewed_by')->nullable();
            $table->string('approved_by')->nullable();

            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_items');
    }
};
