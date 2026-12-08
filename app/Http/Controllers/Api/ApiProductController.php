<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product\Product;
use App\Models\Product\ProductType;
use Illuminate\Http\Request;

class ApiProductController extends Controller
{
    public function types()
    {
        return response()->json(ProductType::get());
    }

    public function list(Request $req)
    {
        $sql = Product::with(['types', 'labels', 'photos']);

        if (!empty($req->typeId)) {
            $sql->where("typeId", $req->typeId);
        }

        if (!empty($req->keyword)) {
            $sql->where(function ($q) use ($req) {
                $q->where('productNo', 'like', '%' . $req->keyword . '%')
                    ->orwhere('productName', 'like', '%' . $req->keyword . '%')
                    ->orwhere('title', 'like', '%' . $req->keyword . '%');
            });
        }

        $list = $sql->paginate(12);
        $data = [];

        foreach ($list as $product) {
            $data[] = $this->getData($product);
        }

        return response()->json([
            "data" => $data,
            "meta" => [
                "current_page" => $list->currentPage(),
                "last_page" => $list->lastPage(),
                "total" => $list->total(),
            ],
        ]);
    }

    public function getData(Product $product)
    {
        $data = [
            "id" => $product->id,
            "productNo" => $product->productNo,
            "productName" => $product->productName,
            "title" => $product->title,
            "content" => $product->content,
            "typeId" => $product->typeId,
            "labelId" => $product->labelId,
            "price" => $product->price,
            "salePrice" => $product->salePrice,
            "qty" => $product->qty,
            "types" => $product->types,
            "labels" => $product->labels,
            "photos" => [],
        ];

        foreach ($product->photos as $photo) {
            $data["photos"][] = [
                "id" => $photo->id,
                "photo" => $photo->photo,
                "big" => $photo->big(),
                "small" => $photo->small(),
                "middle" => $photo->middle(),
            ];
        }

        return $data;
    }

    public function detail(Request $req){
        $product = Product::with(['types', 'labels', 'photos'])->find($req->productId);
        $data = $this->getData($product);
        $data["specs"] = $product->specs;
        return response()->json($data);
    }
}
