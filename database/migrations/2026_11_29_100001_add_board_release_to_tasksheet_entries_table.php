<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Remember the release a row's plan goes to on the board, so the drawer reopens
 * on it. `board_release_chosen` tells "chose No release" apart from "never chosen"
 * (both leave the id null). Without this the picker fell back to the day's running
 * release on every edit, and "Add to board" into a different release than last
 * time recreated every card, since duplicates are only matched within a release.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasksheet_entries', function (Blueprint $table) {
            $table->foreignId('board_release_id')->nullable()->after('feedback')->constrained('releases')->nullOnDelete();
            $table->boolean('board_release_chosen')->default(false)->after('board_release_id');
        });
    }

    public function down(): void
    {
        Schema::table('tasksheet_entries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('board_release_id');
            $table->dropColumn('board_release_chosen');
        });
    }
};
