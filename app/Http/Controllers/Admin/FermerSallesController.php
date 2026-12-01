<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FermerSalles;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FermerSallesController extends Controller
{
    /**
     * Placeholder until the admin page test is written.
     */
    public function index(): Response
    {
        return response('');
    }

    /**
     * Close a room.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $admin */
        $admin = $request->user();

        FermerSalles::query()->create([
            'room' => $request->string('room')->toString(),
            'reason' => $request->string('reason')->toString(),
            'created_by' => $admin->id,
        ]);

        return to_route('admin.fermer-salles');
    }

    /**
     * Reopen a closed room.
     */
    public function destroy(FermerSalles $fermerSalle): RedirectResponse
    {
        $fermerSalle->delete();

        return to_route('admin.fermer-salles');
    }
}
