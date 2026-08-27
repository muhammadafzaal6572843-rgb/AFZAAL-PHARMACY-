<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('medicines', 'rack_number')) {
            Schema::table('medicines', function (Blueprint $table) {
                $table->string('rack_number')->nullable()->after('batch_no');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('medicines', 'rack_number')) {
            Schema::table('medicines', function (Blueprint $table) {
                $table->dropColumn('rack_number');
            });
        }
    }
};
