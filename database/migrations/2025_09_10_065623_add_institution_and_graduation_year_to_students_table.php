<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'institution')) {
                $table->string('institution')->nullable()->after('status');
            }

            if (!Schema::hasColumn('students', 'graduation_year')) {
                $table->year('graduation_year')->nullable()->after('institution');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['institution', 'graduation_year']);
        });
    }
};
