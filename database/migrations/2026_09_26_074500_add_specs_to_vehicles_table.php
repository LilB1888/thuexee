<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            if (! Schema::hasColumn('vehicles', 'seats')) {
                $table->integer('seats')->default(5)->after('type');
            }
            if (! Schema::hasColumn('vehicles', 'transmission')) {
                $table->string('transmission', 50)->default('Tự động')->after('seats');
            }
            if (! Schema::hasColumn('vehicles', 'fuel')) {
                $table->string('fuel', 50)->default('Xăng')->after('transmission');
            }
            if (! Schema::hasColumn('vehicles', 'description')) {
                $table->text('description')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn(['seats', 'transmission', 'fuel', 'description']);
        });
    }
};
