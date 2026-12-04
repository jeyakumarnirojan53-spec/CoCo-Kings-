<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
class CategoryController extends Controller
{
    public function store(Request $r)
    {
        Category::create($r->validate(['name' => 'required|max:100|unique:categories,name']));
        return back()->with('ok', 'Category added');
    }
    public function destroy(Category $category)
    {
        $category->delete(); return back()->with('ok', 'Category removed (its products are now uncategorised)');
    }
}
