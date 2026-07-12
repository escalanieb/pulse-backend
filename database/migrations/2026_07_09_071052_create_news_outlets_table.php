<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_outlets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('platform', ['News Website', 'Facebook', 'YouTube', 'X', 'TikTok', 'Other'])->default('News Website');
            $table->enum('default_region', [
                'NCR', 'CAR', 'Region I', 'Region II', 'Region III', 'Region IV-A',
                'MIMAROPA', 'Region V', 'Region VI', 'Region VII', 'Region VIII',
                'Region IX', 'Region X', 'Region XI', 'Region XII', 'Region XIII', 'BARMM',
            ])->nullable();
            $table->string('default_province')->nullable();
            $table->string('default_city')->nullable();
            $table->string('website_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('x_url')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_outlets');
    }
};
