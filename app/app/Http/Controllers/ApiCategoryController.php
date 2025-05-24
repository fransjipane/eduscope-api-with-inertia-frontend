<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryLongResource;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Models\Newsitem;
use Illuminate\Http\Request;

class ApiCategoryController extends Controller
{
    public function getCategories()
    {
        $categories = Category::orderBy('title', 'desc')->get();

        return CategoryResource::collection($categories);
    }

    public function getNewsitemsByCategory($id)
    {
        $category = Category::with('newsitems.sections')->findOrFail($id);

        return new CategoryLongResource($category);
    }

    public function addCategory(Request $request)
    {
        //
    }

    public function updateCategory(Request $request, $id)
    {
        //
    }

    public function deleteCategory($id)
    {
        //
    }
}
