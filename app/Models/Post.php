<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Comment;
use App\Models\Like;

class Post extends Model
{
    use HasFactory, Sluggable, SoftDeletes;
    protected $fillable = ['category', 'title', 'slug', 'sub_title' , 'detail' , 'image'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title', // The field to use for generating the slug
            ],
        ];
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    

}
