<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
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
        $tickets = Ticket::with(['user','department','assignedTo','ticketMessages.ticketAttachments','ticketHistories'])
        ->paginate(7);
        return view('DashboardAdmin.tickets.tickets',compact('tickets'));
    }

    public function update(string $lang,Ticket $ticket,Request $request): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:open,closed,answered,waiting',
        ]);

        TicketStatusHistories::create([
            'ticket_id' => $ticket->id,
            'old_status' => $ticket->status,
            'new_status' => $data['status']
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

    public function reply(string $lang,Ticket $ticket,Request $request)
    {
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
