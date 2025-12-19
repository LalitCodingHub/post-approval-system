<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostLog extends Model {
    protected $fillable = ['post_id','action'];


    public function post() {
        return $this->belongsTo(Post::class);
    }
}
