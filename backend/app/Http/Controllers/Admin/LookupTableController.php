<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

/**
 * Requirement #4: "Any single list (all dropdown or checkbox lists should
 * be loaded from the database with its own relative table - no json data,
 * no Enum data)". By Bundle 8 there will be 60+ such lookup tables across
 * every module (membership_categories, season_ticket_tiers,
 * disciplinary_sanction_types, partnership_tiers, ...). Rather than a
 * bespoke controller per table, this generic controller CRUDs any
 * registered lookup table by name — the System Settings screen (M39) in
 * the frontend lets the Super Admin manage every one of them from a single
 * page, and it's the same code powering every module's dropdown.
 *
 * Security: only tables explicitly listed in config('lookup_tables') are
 * reachable — the table name is never taken raw from the request.
 */
class LookupTableController extends Controller
{
    public function index(string $table)
    {
        $config = $this->resolveTable($table);

        return \DB::table($config['table'])
            ->orderBy($config['sort_column'] ?? 'id')
            ->get();
    }

    public function store(Request $request, string $table)
    {
        $config = $this->resolveTable($table);
        $data = $request->validate($this->rulesFor($config));

        $id = \DB::table($config['table'])->insertGetId([
            ...$data,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return \DB::table($config['table'])->find($id);
    }

    public function update(Request $request, string $table, int $id)
    {
        $config = $this->resolveTable($table);
        $data = $request->validate($this->rulesFor($config, $id));

        \DB::table($config['table'])->where('id', $id)->update([
            ...$data,
            'updated_at' => now(),
        ]);

        return \DB::table($config['table'])->find($id);
    }

    public function destroy(string $table, int $id)
    {
        $config = $this->resolveTable($table);

        // Soft "deactivate" instead of hard delete when the table has an
        // is_active column, since lookup rows are usually referenced by
        // historical records that must not break.
        if (Schema::hasColumn($config['table'], 'is_active')) {
            \DB::table($config['table'])->where('id', $id)->update(['is_active' => false]);
            return response()->json(['message' => 'Deactivated.']);
        }

        \DB::table($config['table'])->where('id', $id)->delete();
        return response()->json(['message' => 'Deleted.']);
    }

    private function resolveTable(string $table): array
    {
        $registry = config('lookup_tables', []);
        abort_unless(isset($registry[$table]), 404, "Lookup table [{$table}] is not registered.");
        return $registry[$table];
    }

    private function rulesFor(array $config, ?int $ignoreId = null): array
    {
        $rules = [
            'code' => ['sometimes', 'string', 'max:30', Rule::unique($config['table'], 'code')->ignore($ignoreId)],
            'name_en' => ['required', 'string', 'max:150'],
            'name_fr' => ['nullable', 'string', 'max:150'],
            'name_rw' => ['nullable', 'string', 'max:150'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer'],
        ];

        // Only keep rules for columns that actually exist on this table
        return array_intersect_key($rules, array_flip(Schema::getColumnListing($config['table'])));
    }
}
