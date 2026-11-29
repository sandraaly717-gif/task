<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable =['user_id','category_id','content','title'];
    public function categories(){
        return $this->belongsTo(Post::class);
    }

    
    public function users(){
        return $this->belongsTo(User::class);
    }

}
