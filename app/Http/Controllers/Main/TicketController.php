<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Models\TicketStatusHistories;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function show(): View
    {
        $tickets = Ticket::where('user_id',auth()->id())->with('department','ticketMessages.ticketAttachments')->paginate(5);
        $departments = Department::all();
        return view('main.ticket.tickets',compact('tickets','departments'));
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'subject' => 'required|max:120',
            'department_id' => 'required|exists:departments,id',
            'priority' => 'required|in:low,medium,high',
            'message' => 'required|max:1000|string|min:10',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = null;
        try {
            return DB::transaction(function () use ($data,$request,&$path) {
                $ticket = auth()->user()->tickets()->create([
                    'subject' => $data['subject'],
                    'department_id' => $data['department_id'],
                    'status' => 'open',
                    'priority' => $data['priority'],
                    'assigned_to' => null,
                ]);

                $ticketMessage = auth()->user()->ticketMessages()->create([
                    'ticket_id' => $ticket->id,
                    'message' => $data['message'],
                    'is_internal' => 0
                ]);

                if ($request->hasFile('image')) {
                    $path = Storage::disk('public')->putFile('tickets', $data['image']);

                    TicketAttachment::create([
                        'ticket_message_id' => $ticketMessage->id,
                        'file_name' => $data['image']->getClientOriginalName(),
                        'file_path' => $path,
                        'mime_type' => $data['image']->getClientMimeType(),
                        'size' => $data['image']->getSize(),
                    ]);
                }

                TicketStatusHistories::create([
                    'ticket_id' => $ticket->id,
                    'old_status' => null,
                    'new_status' => 'open',
                    'changed_by' => auth()->id(),
                ]);

                \Flasher\Toastr\Prime\toastr('تیکت با موفقیت ارسال شد.','success');
                return back();
            });
        }catch (\Throwable $throwable){
            if ($path){
                Storage::disk('public')->delete($path);
            }

            throw $throwable;
        }
    }

    public function cancel(string $lang,Ticket $ticket): RedirectResponse
    {
        abort_unless($ticket->user_id === auth()->id(), 403);

        if (!in_array($ticket->status,['open','waiting'])){
            toastr('این تیکت قابل لغو نیست.', 'error');
            return back();
        }

        $oldStatus = $ticket->status;
        $ticket->update([
            'status' => 'closed'
        ]);

        TicketStatusHistories::create([
            'ticket_id' => $ticket->id,
            'old_status' => $oldStatus,
            'new_status' => 'closed',
            'changed_by' => auth()->id(),
        ]);

        \Flasher\Toastr\Prime\toastr('تیکت با موفقیت لغو شد.','success');
        return back();
    }

    public function details(string $lang,Ticket $ticket): View
    {
        abort_unless($ticket->user_id === auth()->id(), 403);

        $ticket->load('department','ticketMessages.ticketAttachments','ticketHistories');

        return view('main.ticket.ticketMessages',compact('ticket'));
    }

    public function reply(string $lang,Ticket $ticket,Request $request)
    {
        abort_unless($ticket->user_id === auth()->id(), 403);

        if (in_array($ticket->status,['closed','waiting'])){
            \Flasher\Toastr\Prime\toastr('امکان پاسخ به تیکت های بسته شده وجود ندارد','warning');
            return back();
        }

        $data = $request->validate([
            'message' => 'required|max:1000|string|min:10',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = null;
        try {
            return DB::transaction(function () use ($data,$request,&$path,$ticket) {
                $ticketMessages = $ticket->ticketMessages()->create([
                    'message' => $data['message'],
                    'is_internal' => 0,
                    'user_id' => auth()->id(),
                ]);

                if ($request->hasFile('image')) {
                    $path = Storage::disk('public')->putFile('tickets', $data['image']);

                    TicketAttachment::create([
                        'ticket_message_id' => $ticketMessages->id,
                        'file_name' => $data['image']->getClientOriginalName(),
                        'file_path' => $path,
                        'mime_type' => $data['image']->getClientMimeType(),
                        'size' => $data['image']->getSize(),
                    ]);
                }

                $ticket->update([
                    'status' => 'open',
                ]);

                \Flasher\Toastr\Prime\toastr('پیام جدید با موفقیت ایجاد شد.','success');
                return back();

            });
        }catch (\Throwable $throwable){
            if ($path){
                Storage::disk('public')->delete($path);
            }

            throw $throwable;
        }
    }
}
