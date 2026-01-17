<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use App\Models\Comment;
use Yajra\DataTables\Facades\Datatables;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        if ($request->ajax()) {
            $data = Post::select('*');
            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('image', function($row) {
                    $img = $row->image ?? 'default.png';
                    return '<img src="' . asset('uploads/posts/' . $img) . '" width="50"/>';
                })
                ->addColumn('detail', function($row) {
                    return \Str::limit(strip_tags($row->detail), 50);
                })
                ->rawColumns(['image'])
                ->make(true);
        }

        $totalcats = Category::count();
        $totalposts = Post::count();
        $totalcomments = Comment::count();
        $totaladmins = User::where('is_admin', 1)->count();
        $totalusers = User::count();

        return view('Backend.dashboard', [
            'totalcats' => $totalcats,
            'totalposts' => $totalposts,
            'totalcomments' => $totalcomments,
            'totalusers' => $totalusers,
            'totaladmins' => $totaladmins
        ]);
    }


}


    

