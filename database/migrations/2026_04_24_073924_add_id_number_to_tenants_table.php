<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('id_number')->nullable()->after('phone');
            $table->string('unit_number')->nullable()->after('id_number');
            $table->date('lease_start')->nullable()->after('unit_number');
            $table->date('lease_end')->nullable()->after('lease_start');
            $table->decimal('deposit', 10, 2)->default(0)->after('lease_end');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['id_number', 'unit_number', 'lease_start', 'lease_end', 'deposit']);
        });
    }
};