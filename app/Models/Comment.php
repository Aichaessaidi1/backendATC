<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'comment',
        'user_id', 
        'article_id',
    ];
       // Define the inverse relationship with articles
       public function article()
       {
           return $this->belongsTo(Article::class);
       }
   
       // Define the inverse relationship with users
       public function user()
       {
           return $this->belongsTo(User::class);
       }
}
