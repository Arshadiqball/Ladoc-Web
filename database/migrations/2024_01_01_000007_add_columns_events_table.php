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
        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('status');
            }
            $table->string('featured_image')->nullable()->after('description');
            $table->text('short_description')->nullable()->after('description');
            $table->json('gallery_images')->nullable()->after('hover_image');
            $table->date('event_date')->nullable()->after('gallery_images');
            $table->time('event_time')->nullable()->after('event_date');
            $table->string('location')->nullable()->after('venue_id');
            $table->text('address')->nullable()->after('location');
            $table->string('ticket_url')->nullable()->after('price');
            $table->string('status')->default('draft')->after('is_active');
            $table->boolean('is_trending')->default(false)->after('is_featured');
            $table->integer('views')->default(0)->after('is_trending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'is_featured',
                'is_trending',
                'featured_image',
                'short_description',
                'gallery_images',
                'event_date',
                'event_time',
                'location',
                'address',
                'ticket_url',
                'status',
                'is_trending',
                'views'
            ]);
        });
    }
};
