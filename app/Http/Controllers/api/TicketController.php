<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Events\TicketCreated;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function create(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        $ticket = Ticket::create($request->only(['title', 'description']));
        TicketCreated::dispatch($ticket);
        return response()->json(['message' => 'Ticket created successfully'], 201);
    }

    public function details(string $id)
    {
        if (!is_numeric($id)) {
            return response()->json(['error' => 'Invalid ticket ID'], 400);
        }

        $ticket = Ticket::with('assignedUser')->findOrFail($id);
        return response()->json($ticket);
    }
}
