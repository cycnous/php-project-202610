<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product\Product;
use App\Models\Product\ProductType;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function list(Request $req)
    {
        $sql = Product::with(['types', 'labels', 'photos']);

        if (!empty($req->typeId)) 
        {
            $sql->where("typeId", $req->typeId);
        }

        // SELECT * FROM product WHERE typeId = 1
        // AND (productNo like '%xxx%' OR productName like '%xxx%' or title like '%xxx%')
        if (!empty($req->keyword))
        {
            $sql->where(function ($q) use ($req) {
                $q->where('productNo', 'like', '%'. $req->keyword . '%')
                  ->orwhere('productName', 'like', '%'. $req->keyword . '%')
                  ->orwhere('title', 'like', '%'. $req->keyword . '%');
            });
        }

        // withQueryString: 如果有搜尋, 保留原本的搜尋資料
        $list = $sql->paginate(12)->withQueryString();
        $types = ProductType::get();
        return view('front.product.list', compact('list', 'types'));
    }

    public function detail(Request $req)
    {
        // findOrFail: 找不到時顯示404頁面
        // with: 同時將類別, 標籤, 圖檔一併做查詢, 避免在網頁中每一筆資料要分別查詢類別, 標籤, 圖檔
        $product = Product::with(['types', 'labels', 'photos'])->findOrFail($req->productId);
        return view("front.product.detail", compact('product'));
    }
}
