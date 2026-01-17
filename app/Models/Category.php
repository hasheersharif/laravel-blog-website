<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = ['title', 'detail', 'image', 'slug'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title', // The field to use for generating the slug
            ],
        ];
    }

    use SoftDeletes;
    protected $dates = ['deleted_at'];
}
