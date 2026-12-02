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

        if (!empty($req->typeId)) 
        {
            $sql->where("typeId", $req->typeId);
        }

        if (!empty($req->keyword))
        {
            $sql->where(function ($q) use ($req) {
                $q->where('productNo', 'like', '%'. $req->keyword . '%')
                  ->orwhere('productName', 'like', '%'. $req->keyword . '%')
                  ->orwhere('title', 'like', '%'. $req->keyword . '%');
            });
        }

        $list = $sql->paginate(12);
    }
}
