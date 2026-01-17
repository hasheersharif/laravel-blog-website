<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use HasFactory;

    use SoftDeletes;

    protected $fillable = ['id', 'user_name', 'comment', 'is_aproved'];
    protected $dates = ['deleted_at'];

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }
}
