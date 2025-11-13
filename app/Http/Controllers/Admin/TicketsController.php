<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketsController extends Controller
{
    // GET /api/admin/tickets
    public function index(Request $request){
        $tickets = Ticket::with(['user', 'agent', 'priority', 'status', 'categories', 'labels'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json($tickets);
    }

     // GET /api/admin/tickets/{ticket}
    public function show(Ticket $ticket)
    {
        return response()->json($ticket->load(['user','agent','priority','status','categories','labels','comments']));
    }

     // PUT /api/admin/tickets/{ticket}/assign
     public function assignAgent(Request $request, Ticket $ticket)
     {
         if($request->user()->role!=="agent"){
            return response()->json(["User is not agent"]);
         }
         $request->validate(['agent_id' => 'required|exists:users,id']);
         $ticket->update(['agent_id' => $request->agent_id]);
         return response()->json(['message' => 'Agent assigned successfully', 'ticket' => $ticket]);
     }
 
     // PUT /api/admin/tickets/{ticket}/status
     public function updateStatus(Request $request, Ticket $ticket)
     {
         $request->validate(['status_id' => 'required|exists:statuses,id']);
         $ticket->update(['status_id' => $request->status_id]);
         return response()->json(['message' => 'Status updated successfully']);
     }
 
     // DELETE /api/admin/tickets/{ticket}
     public function destroy(Ticket $ticket)
     {
         $ticket->delete();
         return response()->json(['message' => 'Ticket deleted']);
     }
}
