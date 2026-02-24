<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('user')->latest()->paginate(10);
        
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:5',
            'description' => 'required',
            'priority' => 'required',
        ]);

        $user = \App\Models\User::create([
            'name' => 'User Tiket #' . rand(100, 999), 
            'email' => 'user' . time() . '@example.com', 
            'password' => bcrypt('password123'),
        ]);

        \App\Models\Ticket::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'open',
        ]);

        return redirect()->route('tickets.index')->with('success', 'Tiket baru berhasil dibuat oleh ' . $user->name);
    }

    public function show(Ticket $ticket)
    {
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        return view('tickets.edit', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'title' => 'required|min:5',
            'description' => 'required',
            'status' => 'required|in:open,in_progress,closed',
        ]);

        $ticket->update($request->all());
        return redirect()->route('tickets.index')->with('info', 'Data Tiket Berhasil Diperbarui!');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Tiket Telah Dibatalkan!');
    }
}
