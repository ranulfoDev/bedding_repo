<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Category;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // LIST
    public function index()
    {
        $categories = Category::latest()->paginate(10);

        return view(
            'admin.categories.index',
            compact('categories')
        );
    }

    // CREATE FORM
    public function create()
    {
        return view('admin.categories.create');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|unique:categories,name'

        ]);

        Category::create([

            'name' => $request->name

        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Category created successfully.'
            );
    }

    // EDIT FORM
    public function edit(Category $category)
    {
        return view(
            'admin.categories.edit',
            compact('category')
        );
    }

    // UPDATE
    public function update(
        Request $request,
        Category $category
    ) {

        $request->validate([

            'name' =>
                'required|unique:categories,name,' .
                $category->id

        ]);

        $category->update([

            'name' => $request->name

        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with(
                'success',
                'Category updated successfully.'
            );
    }

    // DELETE
public function destroy(Category $category)
{
    if ($category->auctions()->exists()) {

        return back()->with(
            'error',
            'Cannot delete category with auctions.'
        );
    }

    $category->delete();

    return back()->with(
        'success',
        'Category deleted successfully.'
    );
}
}