<?php

namespace App\Http\Controllers\GoodsAndCategories;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Goods;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\Storage;

class GoodsController extends Controller
{
    public function index()
    {
        $goods = Goods::with('category')->get();

        return ApiResponse::onlyEntity($goods);
    }

    public function read(Request $request)
    {
        $goods = Goods::with('category')->where('id', $request->id)->first();
        if(!$goods){
            return ApiResponse::failed('Goods not found');
        }
        return ApiResponse::onlyEntity($goods);
    }

    public function add(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'name' => 'required|string|unique:goods',
                'description' => 'nullable|string',
                'price' => 'required|numeric',
                'stock' => 'required|integer',
                'sku' => 'nullable|string|unique:goods',
                'image_url' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
                'category_id' => 'required|exists:categories,id'
            ]);

            // create goods
            $goods = new Goods;
            $goods->name = $request->name;
            $goods->description = $request->description;
            $goods->price = $request->price;
            $goods->stock = $request->stock;
            $goods->sku = $request->sku;

            // save image if not null
            if ($request->hasFile('image_url')) {
                $path = $request->file('image_url')->store('goods', 'public'); 
                $goods->image_url = $path;
            }
            $goods->category_id = $request->category_id;
            $goods->save();

            return ApiResponse::success();
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    public function edit(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'id' => 'required|exists:goods,id',
                'name' => 'required|string',
                'description' => 'nullable|string',
                'price' => 'required|numeric',
                'stock' => 'required|integer',
                'sku' => 'nullable|string|unique:goods',
                'image_url' => 'nullable|string',
                'category_id' => 'required|exists:categories,id'
            ]);

            // find goods
            $goods = Goods::find($request->id);
            if(!$goods){
                return ApiResponse::failed('Goods not found');
            }

            // update goods
            $goods->name = $request->name;
            $goods->description = $request->description;
            $goods->price = $request->price;
            $goods->stock = $request->stock;
            $goods->sku = $request->sku;

            // save image if not null
            if ($request->hasFile('image_url')) {
                $path = $request->file('image_url')->store('goods', 'public'); 
                $goods->image_url = $path;
            }
            $goods->category_id = $request->category_id;
            $goods->save();

            return ApiResponse::success();
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }

    public function delete(Request $request)
    {
        try {
            // validate request
            $request->validate([
                'id' => 'required|exists:goods,id'
            ]);

            // find goods
            $goods = Goods::find($request->id);
            if(!$goods){
                return ApiResponse::failed('Goods not found');
            }

            // delete goods
            $goods->delete();

            return ApiResponse::success();
        } catch (\Throwable $th) {
            return ApiResponse::failed($th->getMessage());
        }
    }
}
