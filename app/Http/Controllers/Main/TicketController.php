<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Ticket;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function show(): View
    {
        $tickets = Ticket::where('user_id',auth()->id())->paginate(5);
        $departments = Department::all();
        return view('main.ticket.tickets',compact('tickets','departments'));
    }
}
