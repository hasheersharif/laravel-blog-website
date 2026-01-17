<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\Paginator;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Post;
use App\Models\Comment;
use Yajra\DataTables\Facades\Datatables;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // Displaying Posts
    public function posts(Request $request)
    {
        if ($request->ajax()) {
             $data = Post::select('*');
            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('comments', function($row){
                    $actionBtn = '<a href="/admin/comments/'.$row->id.'" class="btn btn-success btn-sm">comments</a>';
                    return $actionBtn;
                })
                ->addColumn('image', function($row){
                    $img = $row->image ?? 'default.png';
                    $url = asset('uploads/posts/'.$img);
                    return '<img src="'.$url.'" border="0" width="40" class="img-rounded" align="center" />';
                })
                ->addColumn('action', function($row){
                    $actionBtn = '<a href="javascript:void(0)" class="edit btn btn-success btn-sm" data-id="'.$row->id.'">Edit</a> 
                                  <a href="javascript:void(0)" data-id="'.$row->id.'" class="delete btn btn-danger btn-sm">Delete</a>';
                    return $actionBtn;
                })


                ->rawColumns(['action', 'comments', 'image'])
                ->make(true);
        }
        $cats = Category::all();
        return view('Backend.posts', compact('cats'));
    }


    // Displaying Post Details
    function post_detail($slug)
    {
        $post_data = Post::withCount('comments', 'likes')->where('slug', $slug)->first();
        // Paginate the comments for the post
        $post_comments = Comment::where('post', $slug)->simplePaginate(3);
        return view('post_detail' , ['post_detail' => $post_data , 'post_comments' => $post_comments]);
    }

    public function like($id)
    {
        $post = Post::find($id);

        if ($post->likes()->where('user_id', Auth::id())->exists()) {
            // Unlike the post
            $post->likes()->where('user_id', Auth::id())->delete();
            $liked = false; // Set to false since the post was unliked
        } else {
            // Like the post
            $post->likes()->create(['user_id' => Auth::id()]);
            $liked = true; // Set to true since the post was liked
        }

        return response()->json([
            'liked' => $liked,
            'likeCount' => $post->likes()->count()
        ]);
    }

    
    // Inserting Post
    function store(Request $request)
    {
        $post = new Post;

        $post->title = $request->input('title');
        $post->sub_title = $request->input('sub_title');
        $post->slug = \Str::slug($request->input('title'));
        $post->detail = $request->input('detail');
        $post->category = $request->input('category');
        if ($request->hasfile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $file->move('uploads/posts/' , $filename);
            $post->image = $filename;
        }
        // Create a new record in the database
        $post->save();

        // Redirect back or to a success page
        return redirect()->route('admin.posts');
    }

    // Editing Post
    public function getPost($id)
    {
        $post = Post::find($id);
        return response()->json($post);
    }

    // Updating Post
    public function updatePost(Request $request)
    {
        try {
            $post = Post::find($request->input('id'));

            if (!$post) {
                return response()->json(['message' => 'Post not found.'], 404);
            }

            $post->title = $request->input('title');
            $post->sub_title = $request->input('sub_title');
            $post->detail = $request->input('detail');
            $post->slug = \Str::slug($request->input('title'));

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '.' . $extension;
                $file->move('uploads/posts/', $filename);
                $post->image = $filename;
            }

            $post->save();

            return response()->json(['message' => 'Post updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Update failed: ' . $e->getMessage()], 500);
        }
    }


    // Deleting Post
    public function delete($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['message' => 'Post not found.'], 404);
        }

        $post->delete();

        return response()->json(['message' => 'Post deleted successfully.']);
    }
}
