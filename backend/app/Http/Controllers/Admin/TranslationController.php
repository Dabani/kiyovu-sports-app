<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Translation;
use Illuminate\Http\Request;

/**
 * Requirement #10: multi-language dashboard. `publicByLanguage` is
 * consumed directly by the frontend's i18next HTTP backend
 * (GET /api/translations/{lang} — no auth required, it's just UI copy).
 * The `index`/`store`/`update`/`destroy` methods below are the admin-only
 * management screen for editing those strings from the UI.
 */
class TranslationController extends Controller
{
    /** Public: shape i18next expects — { "group.key": "value", ... } */
    public function publicByLanguage(string $languageCode)
    {
        $language = Language::where('code', $languageCode)->firstOrFail();

        $translations = Translation::where('language_id', $language->id)->get();

        $flat = [];
        foreach ($translations as $t) {
            $flat["{$t->group}.{$t->key}"] = $t->value;
        }

        return response()->json($flat)->header('Cache-Control', 'public, max-age=300');
    }

    /** Admin: list all translations, optionally filtered by group/language. */
    public function index(Request $request)
    {
        return Translation::with('language')
            ->when($request->filled('group'), fn ($q) => $q->where('group', $request->string('group')))
            ->when($request->filled('language_id'), fn ($q) => $q->where('language_id', $request->integer('language_id')))
            ->orderBy('group')->orderBy('key')
            ->paginate(50);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'group' => ['required', 'string', 'max:60'],
            'key' => ['required', 'string', 'max:150'],
            'language_id' => ['required', 'exists:languages,id'],
            'value' => ['required', 'string'],
        ]);

        return Translation::updateOrCreate(
            ['group' => $validated['group'], 'key' => $validated['key'], 'language_id' => $validated['language_id']],
            ['value' => $validated['value']]
        );
    }

    public function update(Request $request, Translation $translation)
    {
        $validated = $request->validate(['value' => ['required', 'string']]);
        $translation->update($validated);
        return $translation;
    }

    public function destroy(Translation $translation)
    {
        $translation->delete();
        return response()->json(['message' => 'Deleted.']);
    }
}
