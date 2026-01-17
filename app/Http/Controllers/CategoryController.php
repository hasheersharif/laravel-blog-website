<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Category;
use Yajra\DataTables\Facades\Datatables;

class CategoryController extends Controller
{
    // Redirecting The View
    public function categories(Request $request)
    {
        if ($request->ajax()) {
            $data = Category::select('*');
            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $actionBtn = '<a href="javascript:void(0)" class="edit btn btn-success btn-sm" data-id="'.$row->id.'">Edit</a> <a href="javascript:void(0)" class="delete btn btn-danger btn-sm" data-id="'.$row->id.'">Delete</a>';
                    return $actionBtn;
                })
                ->addColumn('image', function($row){
                    $img = $row->image ?? 'default.png';
                    $url = asset('uploads/categories/' . $img);
                    return '<img src="'.$url.'" border="0" width="50" class="img-rounded" align="center" />';
                })
                ->rawColumns(['action', 'image'])
                ->make(true);
        }

        return view('Backend.categories');
    }


    // Inserting Data to Database
    public function store(Request $request)
    {
        $category = new Category;
        $category->title = $request->input('title');
        $category->detail = $request->input('detail');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $file->move('uploads/categories/', $filename);
            $category->image = $filename;
        }

        $category->save();

        return redirect()->route('admin.categories');
    }

    

    // Editing Category

    public function getCategory($id)
    {
        $category = Category::find($id);
        return response()->json($category);
    }



    // Updating Category
    public function updateCategory(Request $request)
    {
        $category = Category::find($request->input('id'));

        if (!$category) {
            return response()->json(['message' => 'Category not found.'], 404);
        }

        $category->title = $request->input('title');
        $category->detail = $request->input('detail');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $file->move('uploads/categories/', $filename);
            $category->image = $filename;
        }

        $category->save();

        return response()->json(['message' => 'Category updated successfully.']);
    }



    // Deleting Category

    public function deleteCategory($id)
{
    $category = Category::find($id);

    if (!$category) {
        return response()->json(['message' => 'Category not found.'], 404);
    }

    $category->delete();

    return response()->json(['message' => 'Category deleted successfully.']);
}
}
