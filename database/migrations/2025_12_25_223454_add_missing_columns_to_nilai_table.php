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
        Schema::table('nilai', function (Blueprint $table) {
            // Add bobot column if it doesn't exist
            if (!Schema::hasColumn('nilai', 'bobot')) {
                $table->decimal('bobot', 5, 2)->default(100)->after('nilai');
            }
            
            // Rename tanggal_input to tanggal_nilai if tanggal_input exists
            if (Schema::hasColumn('nilai', 'tanggal_input') && !Schema::hasColumn('nilai', 'tanggal_nilai')) {
                $table->renameColumn('tanggal_input', 'tanggal_nilai');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nilai', function (Blueprint $table) {
            if (Schema::hasColumn('nilai', 'bobot')) {
                $table->dropColumn('bobot');
            }
        });
    }
};
