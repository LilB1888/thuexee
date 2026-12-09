<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('rental_contracts', 'total_amount')) {
            Schema::table('rental_contracts', function (Blueprint $table) {
                $table->decimal('total_amount', 15, 2)->default(0);
            });
        }
    }

    public function down(): void
    {
        Schema::table('rental_contracts', function (Blueprint $table) {
            $table->dropColumn('total_amount');
        });
    }
};
