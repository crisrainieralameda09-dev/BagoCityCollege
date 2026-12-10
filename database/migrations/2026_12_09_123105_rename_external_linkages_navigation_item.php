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
        $this->renameLink('Local Government Linkages', 'External Linkages');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->renameLink('External Linkages', 'Local Government Linkages');
    }

    private function renameLink(string $previousLabel, string $newLabel): void
    {
        DB::table('navigation_items')
            ->where('location', 'main')
            ->where('url', '/local-government-linkages')
            ->where('label', $previousLabel)
            ->update(['label' => $newLabel]);
    }
};
