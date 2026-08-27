<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('medicines', 'generic_name')) {
            Schema::table('medicines', function (Blueprint $table) {
                $table->string('generic_name')->nullable()->after('name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('medicines', 'generic_name')) {
            Schema::table('medicines', function (Blueprint $table) {
                $table->dropColumn('generic_name');
            });
        }
    }
};
