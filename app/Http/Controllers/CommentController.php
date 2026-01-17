<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function comments($id, Request $request)
    {
        if ($request->ajax()) {
            $data = Comment::where('post_id', $id)->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $actionBtn = '<a href="javascript:void(0)" class="edit btn btn-success btn-sm">Edit</a> <a href="javascript:void(0)" class="delete btn btn-danger btn-sm">Delete</a>';
                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('Backend.comments', ['postId' => $id]);
    }

    // Commenting On Post
    public function store($id, Request $request)
    {
        // Find the post based on the ID from the URL
        $post = Post::find($id);

        // Check if the post exists
        if ($post) {
            $comment = new Comment;

            // Fill the comment properties
            $comment->user_name = Auth::user()->name;
            $comment->post_id = $id;
            $comment->post = $post->slug; // Store the post content in the 'post' column of the 'comments' table
            $comment->comment = $request->input('comment');

            // Save the comment
            $comment->save();

            // Redirect back to the previous page
            return redirect()->back();
        }

        return response()->json(['error' => 'Post not found!'], 404);
    }

    public function like($id)
    {
        $comment = Comment::find($id);

        if ($comment->likes()->where('user_id', Auth::id())->exists()) {
            // Unlike the comment
            $comment->likes()->where('user_id', Auth::id())->delete();
            $liked = false;
        } else {
            // Like the comment
            $comment->likes()->create(['user_id' => Auth::id()]);
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'likeCount' => $comment->likes()->count()
        ]);
    }
    
    public function edit($id)
    {
        $comment = Comment::findOrFail($id); // Adjust this based on your Comment model

        return response()->json($comment);
    }




    public function update(Request $request)
    {

        $comment = Comment::find($request->input('id'));
        $comment->comment = $request->input('comment');
        $comment->is_approved = $request->has('is_approved') ? true : false; // Assuming 'is_approved' is a boolean field

        $comment->save();

        return redirect()->back();
    }


}