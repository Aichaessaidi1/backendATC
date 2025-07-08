<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use SoftDeletes;

    protected $table = 'articles';

    protected $fillable = [
        'titre',
        'datearticle', 
        'description',
        'image',
        'video',
        'category_id',
        'user_id',
        'mapurl',
        'status'
    ];

    protected $casts = [
        'datearticle' => 'datetime', // Assure que la date est bien traitée
    ];

    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Relation avec la catégorie
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Relation avec les commentaires
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Relation avec les likes
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

 
    // Relation avec les notifications
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

 
}