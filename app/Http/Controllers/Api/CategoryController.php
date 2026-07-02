<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        return auth()->user()->categories()->latest()->get();
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = auth()->user()->categories()->create($request->validated());

        return response()->json($category, 201);
    }

    public function show($id)
    {
        $category = auth()->user()->categories()->findOrFail($id);

        return response()->json($category);
    }

    public function update(StoreCategoryRequest $request, $id)
    {
        $category = auth()->user()->categories()->findOrFail($id);
        $category->update($request->validated());

        return response()->json($category);
    }

    public function destroy($id)
    {
        $category = auth()->user()->categories()->findOrFail($id);
        $category->delete();

        return response()->json(null, 204);
    }
}