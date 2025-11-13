<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Log;
use App\Models\Ticket;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }
    // POST /tickets/{ticket}/comments
    public function store(StoreCommentRequest $req,Ticket $ticket){
        $user=$req->user();
        $this->authorize('view', $ticket);


        $comment = Comment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'content' => $req->content,
            ]);
            Log::create([ 'ticket_id'=>$ticket->id, 'user_id'=>$user->id,
            'action'=>'comment_added', 'old_value'=>null, 'new_value'=>json_encode($comment->toArray()) ]);
            return response()->json($comment->load('user'), 201);
    }
}
