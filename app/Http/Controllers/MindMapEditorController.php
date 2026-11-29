<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MindMapEditorController extends Controller
{
    public function show(Request $request, string $current_team, int $id): Response
    {
        $map = $request->user()
            ->mindMaps()
            ->with([
                'nodes' => fn ($query) => $query->orderBy('id'),
                'connections',
            ])
            ->findOrFail($id);

        return Inertia::render('MindMapEditor', [
            'map' => [
                'id' => $map->id,
                'title' => $map->title,
                'category' => $map->category,
                'color' => $map->color,

                'nodes' => $map->nodes->map(fn ($node) => [
                    'id' => $node->id,
                    'title' => $node->title,
                    'description' => $node->description,
                    'x' => $node->position_x,
                    'y' => $node->position_y,
                    'color' => $node->color,
                ]),

                'connections' => $map->connections->map(fn ($connection) => [
                    'id' => $connection->id,
                    'from' => $connection->from_node_id,
                    'to' => $connection->to_node_id,
                ]),
            ],
        ]);
    }
}
