<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryLongResource;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Models\Newsitem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApiCategoryController extends Controller
{
    public function getCategories()
    {
        $categories = Category::orderBy('weight', 'desc')->get();

        return CategoryResource::collection($categories);
    }

    public function getNewsitemsByCategory($id)
    {
        $category = Category::with('newsitems.sections')->findOrFail($id);

        return new CategoryLongResource($category);
    }

    public function addCategory(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:125|unique:categories,title',
            'weight' => 'required|integer|min:0',
        ]);

        $category = new Category($request->all());
        $category->save();

        return ['message' => 'The category has been created'];
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'title' => [
                'string',
                'max:125',
                Rule::unique('categories', 'title')->ignore($id),
            ],
            'weight' => 'integer|min:0',
        ]);

        $category->update([
            'title' => $request->title,
            'weight' => $request->weight,
        ]);

        return ['message' => 'The category has been updated'];
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return ['message' => 'The category ' . $category->title . ' has been deleted.'];
    }
}
