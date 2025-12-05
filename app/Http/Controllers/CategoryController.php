<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function AllCat(): View
    {
        $categories = Category::latest()->paginate(5);
        $trashCat = Category::onlyTrashed()->latest()->paginate(3);
        
        return view('admin.category.index', compact('categories', 'trashCat'));
    }

    public function AddCat(Request $request): RedirectResponse
    {
        $request->validate([
            'category_name' => 'required|unique:categories|max:255',
        ], [
            'category_name.required' => 'Please Input Category Name',
            'category_name.max' => 'Category Less Than 255 Characters',
        ]);

        $data = [
            'category_name' => $request->category_name,
            'user_id' => Auth::id(),
        ];
        
        DB::table('categories')->insert($data);

        return redirect()->back()->with('success', 'Category Inserted Successfully');
    }

    public function Edit(int $id): View
    {
        $category = DB::table('categories')->where('id', $id)->first();

        return view('admin.category.edit', compact('category'));
    }

    public function Update(Request $request, int $id): RedirectResponse
    {
        $data = [
            'category_name' => $request->category_name,
            'user_id' => Auth::id(),
        ];
        
        DB::table('categories')->where('id', $id)->update($data);

        return redirect()->route('all.category')->with('success', 'Category Updated Successfully');
    }

    public function SoftDeletes(int $id): RedirectResponse
    {
        Category::find($id)->delete();
        
        return redirect()->back()->with('success', 'Category Soft Deleted Successfully');
    }

    public function Restore(int $id): RedirectResponse
    {
        Category::withTrashed()->find($id)->restore();
        
        return redirect()->back()->with('success', 'Category Restored Successfully');
    }

    public function PDelete(int $id): RedirectResponse
    {
        Category::onlyTrashed()->find($id)->forceDelete();

        return redirect()->back()->with('success', 'Category Permanently Deleted Successfully');
    }
}
