<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function show(): View
    {
        $tickets = Ticket::with(['user','department','assignedTo','ticketMessages.ticketAttachments','ticketHistories'])
        ->paginate(7);
        return view('DashboardAdmin.tickets.tickets',compact('tickets'));
    }

    public function update(string $lang,Ticket $ticket,Request $request): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:open,closed,answered,waiting',
        ]);

        $ticket->update([
            'status' => $data['status'],
        ]);

        \Flasher\Toastr\Prime\toastr('وضعیت باموفقیت تغییر کرد','success');
        return back();
    }

    public function read(string $lang,Ticket $ticket): void
    {
        $ticket->update([
            'assigned_to' => auth()->id()
        ]);
    }
}
