@extends('front.layout')
@section('title','產品介紹')
@section('content')
<div class="page-hero">
    <div class="container">
        <h1><i class="fa fa-box-open"></i>產品介紹</h1>
        <div class="breadcrumb"><a href="/">首頁</a> <i class="fa fa-chevron-right"></i> 產品介紹</div>
    </div>
</div>

<div class="section">
    <div class="container">
        <div class="list-toolbar">
            <div class="cat-tabs">
                <a href="/products" class="cat-tab {{ empty(request('typeId')) ? 'active' : '' }}">全部</a>
                @foreach($types as $data)
                <a href="/products/{{ $data->id }}" class="cat-tab {{ request('typeId') == $data->id ? 'active' : '' }}">{{ $data->title }}</a>
                @endforeach
            </div>
            <!-- get 會顯示資料在網址上, post不會所以改用post, 並且要調整路由
             例如http://127.0.0.1:8000/products?_token=EyNuVidx6nRA3TBIaNcMfad6VG4uZObo0KtPmlI3&typeId=&keyword=%E5%8F%B0%E7%81%A3 -->
            <form class="search-box" method="post" action="/products">
                @csrf
                <input type="hidden" name="typeId" value="{{ request('typeId') }}">
                <i class="fa fa-search"></i>
                <input type="search" class="form-control" id="keyword" name="keyword" value="{{ request('keyword') }}" />
            </form>
        </div>

        <div class="product-grid" id="product-grid">
            {{--
                迴圈
                1. foreach
                2. for
                3. while
                4. do while
            --}}
            <!-- @foreach($list as $data)
            <a href="/products/detail/{{ $data->id }}" class="product-card" data-cat="cat1">
                <div class="product-img ph">
                    @if ($data->firstPhoto())
                    <img src="{{ $data->firstPhoto()->middle() }}" alt="{{ $data->productName }}">
                    @else
                    <i class="fa fa-cube"></i>
                    @endif
                    @if ($data->labels)
                    <span class="product-badge">{{ $data->labels->label }}</span>
                    @endif
                </div>
                <div class="product-info">
                    <div class="product-cat">{{ $data->types->title}}</div>
                    <div class="product-title">{{ $data->product_name }}</div>
                    <div class="product-no">NO. {{ $data->productNo }}</div>
                    <div class="product-price"><span class="price-now">NT$ {{ number_format($data->salePrice) }}</span><span class="price-was">NT$ {{ number_format($data->price) }}</span></div>
                </div>
            </a>
            @endforeach -->

            @for($i=0; $i<count($list); $i++)
                <a href="/products/detail/{{ $list[$i]->id }}" class="product-card" data-cat="cat1">
                <div class="product-img ph">
                    @if ($list[$i]->firstPhoto())
                    <img src="{{ $list[$i]->firstPhoto()->middle() }}" alt="{{ $list[$i]->productName }}">
                    @else
                    <i class="fa fa-cube"></i>
                    @endif
                    @if ($list[$i]->labels)
                    <span class="product-badge">{{ $list[$i]->labels->label }}</span>
                    @endif
                </div>
                <div class="product-info">
                    <div class="product-cat">{{ $list[$i]->types->title}}</div>
                    <div class="product-title">{{ $list[$i]->product_name }}</div>
                    <div class="product-no">NO. {{ $list[$i]->productNo }}</div>
                    <div class="product-price">
                        <span class="price-now">NT$ {{ number_format($list[$i]->salePrice) }}</span>
                        <span class="price-was">NT$ {{ number_format($list[$i]->price) }}</span>
                    </div>
                </div>
                </a>
                @endfor
        </div>
        {{--
            判斷是否沒資料($list為空)
            1. if (empty($list))
            2. if (sizeof($list)<=0)
            3. if (count($list)<=0)
            4. if ($list->isEmpty())
        --}}
        @if ($list->isEmpty())
        <div class="empty-state hidden" id="empty-state"><i class="fa fa-search"></i>
            <p>找不到符合的產品</p>
        </div>
        @endif

        <!-- 分頁 -->
        {{ $list->links() }}
        <!-- <div class="pagination">
            <span class="disabled"><i class="fa fa-chevron-left"></i></span>
            <span class="active">1</span>
            <a href="#">2</a>
            <a href="#">3</a>
            <a href="#"><i class="fa fa-chevron-right"></i></a>
        </div> -->
    </div>
</div>
@endsection