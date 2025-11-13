<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index(Ticket $ticket, User $user){
    $this->authorize('view',$ticket);
    return response()->json(Ticket::where('agent_id',$user->id));
    }
    // GET /Ticket/{id}
    public function show(Ticket $ticket){
        $this->authorize('view',$ticket);
        return response()->json($ticket->load(['user','agent','priority','status','categories','labels','comments']));
    }

    public function store(Request $req,Ticket $ticket){
        $user=$req->user();
        $this->authorize('view', $ticket);


        $comment = Comment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'content' => $req->content,
            ]);
            return response()->json($comment->load('user'), 201);
    }
}
