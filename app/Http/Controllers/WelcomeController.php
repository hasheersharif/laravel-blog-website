<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use App\Models\Post;
use App\Models\Comment;

class WelcomeController extends Controller
{
    function welcome()
    {
        $posts = Post::paginate(2);
        $comments = Comment::whereIn('post_id', $posts->pluck('id'))->get()->groupBy('post_id');

        return view('index', ['posts' => $posts, 'comments' => $comments]);
    }
}
