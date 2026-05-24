<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Jobs\SendTicketEmailJob;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Auth::user()->tickets()->with('categories')->latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('tickets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'categories' => 'required|array',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $request->except(['categories', 'attachment']);

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        $ticket = Auth::user()->tickets()->create($data);
        $ticket->categories()->attach($request->categories);

        SendTicketEmailJob::dispatch($ticket);

        return redirect()->route('tickets.index');
    }

    public function show(Ticket $ticket)
    {
        Gate::authorize('view', $ticket);
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        Gate::authorize('update', $ticket);
        $categories = Category::all();
        return view('tickets.edit', compact('ticket', 'categories'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        Gate::authorize('update', $ticket);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:open,in_progress,resolved',
            'priority' => 'required|in:low,medium,high',
            'categories' => 'required|array',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $request->except(['categories', 'attachment']);

        if ($request->hasFile('attachment')) {
            if ($ticket->attachment) {
                Storage::disk('public')->delete($ticket->attachment);
            }
            $data['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        $ticket->update($data);
        $ticket->categories()->sync($request->categories);

        return redirect()->route('tickets.index');
    }

    public function destroy(Ticket $ticket)
    {
        Gate::authorize('delete', $ticket);
        
        if ($ticket->attachment) {
            Storage::disk('public')->delete($ticket->attachment);
        }
        
        $ticket->delete();

        return redirect()->route('tickets.index');
    }

    public function downloadPdf(Ticket $ticket)
    {
        Gate::authorize('view', $ticket);
        $ticket->load('categories');
        $pdf = Pdf::loadView('tickets.pdf', compact('ticket'));
        return $pdf->download('ticket_reporte_' . $ticket->id . '.pdf');
    }
}