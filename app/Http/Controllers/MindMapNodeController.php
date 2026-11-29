<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MindMapNodeController extends Controller
{
    public function store(Request $request, string $current_team, int $id): RedirectResponse
    {
        $map = $request->user()
            ->mindMaps()
            ->findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $nodeCount = $map->nodes()->count();

        $angle = $nodeCount * 2.4;
        $radius = 180 + ($nodeCount % 3) * 35;

        $positionX = 450 + cos($angle) * $radius;
        $positionY = 300 + sin($angle) * $radius;

        $map->nodes()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'position_x' => $positionX,
            'position_y' => $positionY,
            'color' => $validated['color'] ?? '#9b7bff',
        ]);

                return back();
            }

            public function update(
                Request $request,
                string $current_team,
                int $id,
                int $nodeId
            ): RedirectResponse {
                $map = $request->user()
                    ->mindMaps()
                    ->findOrFail($id);
            
                $node = $map->nodes()->findOrFail($nodeId);
            
                $validated = $request->validate([
                    // Координаты передаются при перетаскивании
                    'x' => ['sometimes', 'required', 'numeric', 'between:0,5000'],
                    'y' => ['sometimes', 'required', 'numeric', 'between:0,5000'],
            
                    // Поля мысли передаются при редактировании
                    'title' => ['sometimes', 'required', 'string', 'max:255'],
                    'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
                    'color' => ['sometimes', 'required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
                ]);
            
                $updates = [];
            
                if (array_key_exists('x', $validated)) {
                    $updates['position_x'] = $validated['x'];
                }
            
                if (array_key_exists('y', $validated)) {
                    $updates['position_y'] = $validated['y'];
                }
            
                if (array_key_exists('title', $validated)) {
                    $updates['title'] = $validated['title'];
                }
            
                if (array_key_exists('description', $validated)) {
                    $updates['description'] = $validated['description'];
                }
            
                if (array_key_exists('color', $validated)) {
                    $updates['color'] = $validated['color'];
                }
            
                if (!empty($updates)) {
                    $node->update($updates);
                }
            
                return back();
            }
    public function destroy(
    Request $request,
    string $current_team,
    int $id,
    int $nodeId
): RedirectResponse {
    $map = $request->user()
        ->mindMaps()
        ->findOrFail($id);

    $node = $map->nodes()->findOrFail($nodeId);
    $node->delete();

    return back();
}
}
