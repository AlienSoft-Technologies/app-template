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
        Schema::table('pending_actions', function (Blueprint $table) {
            $table->foreignId('organisation_id')
                ->nullable()
                ->after('id')
                ->constrained()
                ->cascadeOnDelete();
        });

        DB::table('pending_actions')
            ->select(['id', 'actors'])
            ->orderBy('id')
            ->each(function (object $pendingAction): void {
                $actorIds = json_decode((string) $pendingAction->actors, associative: true, flags: JSON_THROW_ON_ERROR);

                if (! is_array($actorIds)) {
                    throw new RuntimeException("Pending action [{$pendingAction->id}] has invalid actors.");
                }

                /** @var list<int> $actorIds */
                $actorIds = array_values(array_filter($actorIds, is_int(...)));
                $organisationIds = DB::table('users')
                    ->whereIn('id', $actorIds)
                    ->pluck('current_organisation_id', 'id');

                $organisationId = collect($actorIds)
                    ->map(fn (int $actorId) => $organisationIds->get($actorId))
                    ->first(fn (?int $organisationId) => $organisationId !== null);

                if ($organisationId === null) {
                    throw new RuntimeException("Pending action [{$pendingAction->id}] cannot be assigned to an organisation.");
                }

                DB::table('pending_actions')
                    ->where('id', $pendingAction->id)
                    ->update(['organisation_id' => $organisationId]);
            });

        Schema::table('pending_actions', function (Blueprint $table) {
            $table->foreignId('organisation_id')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pending_actions', function (Blueprint $table) {
            $table->dropForeign(['organisation_id']);
            $table->dropColumn('organisation_id');
        });
    }
};
