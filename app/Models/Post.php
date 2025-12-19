<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model {
    protected $fillable = ['user_id','title','body','status','approved_by','rejected_reason'];


    public function user() {
        return $this->belongsTo(User::class);
    }


    public function logs() {
        return $this->hasMany(PostLog::class);
    }
}
