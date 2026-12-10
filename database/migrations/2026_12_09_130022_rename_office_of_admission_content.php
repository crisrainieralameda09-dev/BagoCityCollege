<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->renameOffice('Office of Administration', 'Office of Admission');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->renameOffice('Office of Admission', 'Office of Administration');
    }

    private function renameOffice(string $previousName, string $newName): void
    {
        Schema::table('administration_contents', function (Blueprint $table) use ($newName): void {
            $table->string('title')->default($newName)->change();
        });

        $this->replaceCopy('administration_contents', ['title', 'subtitle', 'content', 'head_name', 'head_position', 'head_message'], $previousName, $newName);
        $this->replaceCopy('faqs', ['answer', 'link_label'], $previousName, $newName);
    }

    /** @param list<string> $columns */
    private function replaceCopy(string $table, array $columns, string $previousName, string $newName): void
    {
        $query = DB::table($table)->select('id', ...$columns);

        if ($table === 'faqs') {
            $query->where('url', '/office-of-administration');
        }

        $query->eachById(function (object $record) use ($table, $columns, $previousName, $newName): void {
            $changes = [];

            foreach ($columns as $column) {
                $value = $record->{$column};

                if (is_string($value) && str_contains($value, $previousName)) {
                    $changes[$column] = str_replace($previousName, $newName, $value);
                }
            }

            if ($changes !== []) {
                DB::table($table)->where('id', $record->id)->update($changes);
            }
        });
    }
};
