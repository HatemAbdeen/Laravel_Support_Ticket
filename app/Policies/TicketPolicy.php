<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TicketPolicy
{
    use HandlesAuthorization;
    public function __construct()
    {
        
    }
    public function view(User $user,Ticket $ticket){
        if ($user->isAdmin()) return true;
        if ($user->isAgent()&& $ticket->agent_id===$user->id) return true;
        if ($user->isUser()&& $ticket->user_id===$user->id) return true;
        return false;
    }

    public function update(User $user,Ticket $ticket){
        if ($user->isAdmin()) return true;
        if ($user->isAgent()&& $ticket->agent_id===$user->id) return true;
        if ($user->isUser()&&$ticket->user_id===$user->id) return true;
        return false;
    }
    public function assignAgent(User $user){
        return $user->isAdmin();
    }

}
