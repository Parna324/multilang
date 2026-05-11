<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('image')->index();
            $table->string('region')->nullable()->after('status')->index();
            $table->unsignedInteger('views_count')->default(0)->after('region');
            $table->json('metadata')->nullable()->after('views_count');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['status', 'region', 'views_count', 'metadata']);
        });
    }
};
