<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->renameLink('Office of Administration', 'Office of Admission');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->renameLink('Office of Admission', 'Office of Administration');
    }

    private function renameLink(string $previousLabel, string $newLabel): void
    {
        $dropdownIds = DB::table('navigation_items')
            ->where('location', 'main')
            ->where('type', 'dropdown')
            ->where('label', 'ADMISSIONS & SCHOLARSHIPS')
            ->pluck('id');

        DB::table('navigation_items')
            ->whereIn('parent_id', $dropdownIds)
            ->where('location', 'main')
            ->where('url', '/office-of-administration')
            ->where('label', $previousLabel)
            ->update(['label' => $newLabel]);
    }
};
