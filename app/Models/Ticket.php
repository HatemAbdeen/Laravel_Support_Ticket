<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'user_id','agent_id','title','description','priority_id','status_id'];

        public function user(){
           return  $this->belongsTo(User::class,'user_id');
        }
        public function agent() { return $this->belongsTo(User::class,'agent_id'); }

        public function priority() { return $this->belongsTo(Priority::class); }
        public function status() { return $this->belongsTo(Status::class); }
        public function categories() { return $this->belongsToMany(Category::class); }
        public function labels() { return $this->belongsToMany(Label::class); }
        public function comments() { return $this->hasMany(Comment::class); }
        public function attachments() { return $this->hasMany(Attachment::class); }
        public function logs() { return $this->hasMany(Log::class); }
}
