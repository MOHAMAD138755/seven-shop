<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function show(): View
    {
        $tickets = Ticket::with(['user','department','assignedTo','ticketMessages.ticketAttachments','ticketHistories'])
        ->paginate(7);
        return view('DashboardAdmin.tickets.tickets',compact('tickets'));
    }
}
