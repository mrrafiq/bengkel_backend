<?php

namespace App\Http\Controllers\GoodsAndCategories;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    // get all categories
    public function index()
    {
        $categories = Category::all();

        return ApiResponse::onlyEntity($categories);
    }

    // get single category
    public function read(Request $request)
    {
        $category = Category::find($request->id);
        if(!$category){
            return ApiResponse::failed('Category not found');
        }
        return ApiResponse::onlyEntity($category);
    }

    // create new category
    public function add(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'name' => 'required|string|unique:categories',
                'description' => 'nullable|string'
            ]);

            // create category
            $category = new Category;
            $category->name = $request->name;
            $category->description = $request->description;
            $category->save();

            return ApiResponse::success();
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    // update category
    public function edit(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'name' => 'required|string|unique:categories,name',
                'description' => 'nullable|string'
            ]);

            // find category
            $category = Category::find($request->id);
            if(!$category){
                return ApiResponse::failed('Category not found');
            }

            // update category
            $category->name = $request->name;
            $category->description = $request->description;
            $category->save();

            return ApiResponse::success();
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    // delete category
    public function delete(Request $request)
    {
        try {
            // find category
            $category = Category::find($request->id);
            if(!$category){
                return ApiResponse::failed('Category not found');
            }

            // delete category
            $category->delete();

            return ApiResponse::success();
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }
}
