<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'vendor_id')) {
                $table->foreignId('vendor_id')->nullable()->after('category_id')->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('products', 'status')) {
                $table->string('status')->default('pending')->after('image');
            }
            if (!Schema::hasColumn('products', 'region')) {
                $table->string('region')->nullable()->index()->after('status');
            }
            if (!Schema::hasColumn('products', 'views_count')) {
                $table->unsignedInteger('views_count')->default(0)->after('region');
            }
            if (!Schema::hasColumn('products', 'metadata')) {
                $table->json('metadata')->nullable()->after('views_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'vendor_id')) {
                $table->dropForeign(['vendor_id']);
            }
            $columns = ['vendor_id', 'status', 'region', 'views_count', 'metadata'];
            $drop = array_values(array_filter($columns, fn ($column) => Schema::hasColumn('products', $column)));
            if ($drop) {
                $table->dropColumn($drop);
            }
        });
    }
};
