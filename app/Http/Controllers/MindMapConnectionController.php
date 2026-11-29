<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MindMapConnectionController extends Controller
{
    public function store(
        Request $request,
        string $current_team,
        int $id
    ): RedirectResponse {
        $map = $request->user()
            ->mindMaps()
            ->findOrFail($id);

        $validated = $request->validate([
            'from_node_id' => ['required', 'integer'],
            'to_node_id' => ['required', 'integer', 'different:from_node_id'],
        ]);

        $fromNode = $map->nodes()->findOrFail($validated['from_node_id']);
        $toNode = $map->nodes()->findOrFail($validated['to_node_id']);

        // Не создаём дубликат линии, в том числе в обратном направлении.
        $alreadyExists = $map->connections()
            ->where(function ($query) use ($fromNode, $toNode) {
                $query
                    ->where('from_node_id', $fromNode->id)
                    ->where('to_node_id', $toNode->id);
            })
            ->orWhere(function ($query) use ($fromNode, $toNode) {
                $query
                    ->where('from_node_id', $toNode->id)
                    ->where('to_node_id', $fromNode->id);
            })
            ->exists();

        if (! $alreadyExists) {
            $map->connections()->create([
                'from_node_id' => $fromNode->id,
                'to_node_id' => $toNode->id,
            ]);
        }

        return back();
    }

    public function destroy(
        Request $request,
        string $current_team,
        int $id,
        int $connectionId
    ): RedirectResponse {
        $map = $request->user()
            ->mindMaps()
            ->findOrFail($id);

        $connection = $map->connections()->findOrFail($connectionId);
        $connection->delete();

        return back();
    }
}