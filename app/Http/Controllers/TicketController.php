<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Log;
use App\Models\Ticket;
use App\Policies\TicketPolicy;
use Illuminate\Http\Request;


class TicketController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }
    //GET    /ticketes
    public function index(Request $request){
        $user=$request->user();
        if($user->isAdmin()){
            $query=Ticket::query();
        } else if($user->isAgent()){
            $query=Ticket::where("agent_id",$user->id);    
        }else{
            $query = Ticket::where('user_id', $user->id);
        }


        if($request->filled('status_id')){
            $query->where('status_id',$request->status_id);
        }
        if ($request->filled('priority_id')){ 
            $query->where('priority_id',$request->priority_id);
        }
        $tickets = $query->with(['user','agent','priority','status','categories','labels'])->paginate(15);
        return response()->json($tickets);
    }

    //POST /tickets

    public function store(StoreTicketRequest $req){
        $data=$req->validated();
        $user=$req->user();

        $ticket = Ticket::create([
            'user_id' => $user->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'priority_id' => $data['priority_id'] ?? null,
            'status_id' => $data['status_id'] ?? null,
            ]);

            if (!empty($data['category_ids'])){ 
                $ticket->categories()->sync($data['category_ids']);
            }
            if (!empty($data['label_ids'])) {   
                $ticket->labels()->sync($data['label_ids']);    

            }
        Log::create([ 'ticket_id'=>$ticket->id, 'user_id'=>$user->id,
            'action'=>'created', 'old_value'=>null, 'new_value'=>json_encode($ticket->toArray()) ]);

        return response()->json($ticket->load(['user','priority','status','categories','labels']), 200);

        }


    // GET /tickets/{ticket}

    public function show(Ticket $ticket){
        $this->authorize('view',$ticket);
        return response()->json($ticket->load(['user','agent','priority','status','categories','labels','comments']));
    }

    
    // PUT/PATCH /tickets/{ticket}
    public function update(UpdateTicketRequest $req, Ticket $ticket){
            $this->authorize('update',$ticket);
            $data = $req->validated();
            $old = $ticket->toArray();
            
            $ticket->fill($data);   
            $ticket->save();

            if (isset($data['category_ids'])) $ticket->categories()->sync($data['category_ids']);
            if (isset($data['label_ids'])) $ticket->labels()->sync($data['label_ids']);

            $changes = array_diff_assoc($ticket->toArray(), $old);
            if (!empty($changes)) {
            Log::create([ 'ticket_id'=>$ticket->id, 'user_id'=>auth()->id(),
            'action'=>'updated', 'old_value'=>json_encode($old),
            'new_value'=>json_encode($ticket->toArray()) ]);
            }
            return response()->json($ticket->fresh()->load(['user','agent','priority','status','categories','labels']));

    }

    // DELETE /tickets/{ticket}

    public function destroy(Ticket $ticket){
        $this->authorize('update', $ticket);
        $ticket->delete();
        return response()->json(['message'=>'Ticket deleted']);
    }
}

