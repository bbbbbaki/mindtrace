<?php

namespace App\Http\Controllers;

use App\Models\TeamInvitation;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $email = strtolower($request->user()->email);

        $pendingInvitations = TeamInvitation::query()
            ->with(['inviter', 'team'])
            ->whereRaw('LOWER(email) = ?', [$email])
            ->whereNull('accepted_at')
            ->where(fn ($query) => $query
                ->whereNull('expires_at')
                ->orWhere('expires_at', '>=', now()))
            ->latest()
            ->get()
            ->map(fn (TeamInvitation $invitation) => [
                'code' => $invitation->code,
                'inviterName' => $invitation->inviter->name,
                'team' => [
                    'name' => $invitation->team->name,
                    'slug' => $invitation->team->slug,
                ],
            ]);

            $mindMaps = $request->user()
            ->mindMaps()
            ->withCount('nodes')
            ->latest('updated_at')
            ->get()
            ->map(fn ($map) => [
                'id' => $map->id,
                'title' => $map->title,
                'category' => $map->category,
                'nodes' => $map->nodes_count,
                'updated' => $map->updated_at->diffForHumans(),
                'color' => $map->color,
            ]);
        return Inertia::render('Dashboard', [
            'pendingInvitations' => $pendingInvitations,
            'maps' => $mindMaps,
        ]);
    }
}