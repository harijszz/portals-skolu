<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('grades')->update(['value' => DB::raw('ROUND(value)')]);

        Schema::table('grades', function (Blueprint $table) {
            $table->unsignedTinyInteger('value')->change();
        });
    }

    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->decimal('value', 4, 2)->change();
        });
    }
};
