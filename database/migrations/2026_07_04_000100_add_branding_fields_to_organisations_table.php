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
        Schema::table('organisations', function (Blueprint $table) {
            $table->string('letterhead_path', 2048)->nullable()->after('tax_pin');
            $table->string('footer_path', 2048)->nullable()->after('letterhead_path');
            $table->string('brand_primary_color', 9)->nullable()->after('footer_path');
            $table->string('brand_accent_color', 9)->nullable()->after('brand_primary_color');
            $table->string('sender_name')->nullable()->after('brand_accent_color');
            $table->string('reply_to_email')->nullable()->after('sender_name');
            $table->boolean('allow_ai_training')->default(false)->after('reply_to_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organisations', function (Blueprint $table) {
            $table->dropColumn([
                'letterhead_path',
                'footer_path',
                'brand_primary_color',
                'brand_accent_color',
                'sender_name',
                'reply_to_email',
                'allow_ai_training',
            ]);
        });
    }
};
