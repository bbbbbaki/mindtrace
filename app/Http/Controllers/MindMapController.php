<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class MindMapController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        $request->user()->mindMaps()->create([
            'title' => $validated['title'],
            'category' => $validated['category'] ?? 'Без категории',
            'color' => $validated['color'] ?? '#9b7bff',
        ]);

        return back();
    }

    public function update(Request $request, string $current_team, int $id): RedirectResponse
{
    $validated = $request->validate([
        'title' => ['required', 'string', 'max:255'],
    ]);

    $map = $request->user()->mindMaps()->findOrFail($id);

    $map->title = $validated['title'];
    $map->save();

    return back();
}

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $map = $request->user()->mindMaps()->findOrFail($id);

        $map->delete();

        return back();
    }
}