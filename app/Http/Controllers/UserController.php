<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use Yajra\DataTables\Facades\Datatables;

class UserController extends Controller
{
    
    public function users(Request $request)
    {
        if ($request->ajax()) {
            $data = User::select('*');
            return DataTables::of($data)
                ->addIndexColumn()
                 ->addColumn('action', function($row){
                    $actionBtn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="edit btn btn-success btn-sm edit-btn">Edit</a> 
                                  <a href="javascript:void(0)" data-id="'.$row->id.'" class="delete btn btn-danger btn-sm delete-btn">Delete</a>';
                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('Backend.user');
    }

    
    public function edit($id)
    {
        $user = User::find($id);

        return response()->json($user);
    }


    public function update(Request $request)
    {
        $user = User::find($request->id);

        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->is_admin = $request->input('role');
        $user->save();

        return response()->json(['message' => 'User updated successfully']);
    }



    // Deleting Post
    function delete($id)
    {
        User::destroy($id);
        return redirect('/dashboard/users');
    }
}
