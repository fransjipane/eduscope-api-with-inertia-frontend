<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryLongResource;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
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
        ],
            [
                'title.required' => 'De titel is verplicht.',
                'title.string' => 'De titel moet een tekst zijn.',
                'title.max' => 'De titel mag maximaal 125 tekens bevatten.',
                'title.unique' => 'Deze titel bestaat al.',
                'weight.required' => 'Het gewicht is verplicht.',
                'weight.integer' => 'Het gewicht moet een heel getal zijn.',
                'weight.min' => 'Het gewicht moet minimaal 0 zijn.',
            ]);

        $category = new Category($request->all());
        $category->save();

        return ['message' => 'De rubriek is succesvol aangemaakt'];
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
        ],
            [
                'title.string' => 'De titel moet een tekst zijn.',
                'title.max' => 'De titel mag maximaal 125 tekens bevatten.',
                'title.unique' => 'Deze titel bestaat al.',
                'weight.integer' => 'Het gewicht moet een geheel getal zijn.',
                'weight.min' => 'Het gewicht moet minimaal 0 zijn.',
            ]);

        $category->update([
            'title' => $request->title,
            'weight' => $request->weight,
        ]);

        return ['message' => 'De rubriek is succesvol aangepast'];
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return ['message' => 'De rubriek is succesvol verwijderd'];
    }
}
