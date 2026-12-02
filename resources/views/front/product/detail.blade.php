@extends('front.layout')
@section('title','[產品明細]'.$product->product_name)
@section('content')
<div class="page-hero compact">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">首頁</a> <i class="fa fa-chevron-right"></i>
            <a href="/products">產品介紹</a> <i class="fa fa-chevron-right"></i>
            @if ($product->types)
            <a href="/products/{{ $product->typeId }}">{{ $product->types->title }}</a> <i class="fa fa-chevron-right"></i>
            @endif
            {{ $product->productName }}
        </div>
    </div>
</div>

<div class="section">
    <div class="container">
        <div class="product-detail">
            <!-- 圖片區 -->
            <div class="gallery">
                <div class="gallery-main ph">
                    @if ($product->photos->count()>0)
                    <img id="main-img" src="{{ $product->firstPhoto()->big() }}" alt="{{ $product->productName }}">
                    @else
                    <i class="fa fa-cube" id="main-icon"></i>
                    @endif
                </div>
                @if ($product->photos->count()>1)
                <div class="thumbs-wrap">
                    <div class="thumbs">
                        <!-- 
                            html 中的 data-xxx, 對應到 javascript 的 dataset.xxx,
                            例如 data-big 在 javascript 中用 dataset.big; data-small 在 javascript 中用 dataset.small
                        -->
                        @foreach($product->photos as $i => $data)
                        <div class="gallery-thumb ph {{ $i == 0 ? 'active':'' }}" data-big="{{ $data->big() }}" onclick="switchImg(this)">
                            <img src="{{ $data->small() }}" alt="">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- 商品資訊 -->
            <div>
                @if ($product->types)
                <span class="product-cat-tag">{{ $product->types->title }}</span>
                @endif
                @if ($product->labels)
                <span class="product-cat-tag" style="background: var(--danger); color:#FFF">{{ $product->labels->label}}</span>
                @endif
                <h1 class="product-title-lg">{{ $product->productName }}</h1>
                <p class="product-subtitle">{{ $product->title}}</p>
                <p class="product-no-lg">商品編號：NO. {{ $product->productNo}}</p>

                <div class="price-block">
                    <span class="sale-price">NT$ {{ number_format($product->salePrice)}}</span>
                    <span class="original-price">NT$ {{ number_format($product->price)}}</span>
                </div>

                @if ($product->specs->count()>0)
                <div class="spec-title"><i class="fa fa-list-ul"></i> 產品規格</div>
                <table class="spec-table">
                    @foreach($product->specs as $data)
                    <tr>
                        <td>{{ $data->title }}</td>
                        <td>{{ $data->content }}</td>
                    </tr>
                    @endforeach
                </table>
                @endif

                <div class="qty-cart">
                    <div class="qty-ctrl lg">
                        <button class="qty-btn" onclick="changeQty(-1)"><i class="fa fa-minus"></i></button>
                        <input type="number" class="qty-num" id="qty" value="1" min="1" max="{{ $product->qty }}" oninput="changeQty(this.value)" />
                        <button class="qty-btn" onclick="changeQty(1)"><i class="fa fa-plus"></i></button>
                    </div>
                    <button class="btn btn-gold btn-lg" onclick="addToCart()"><i class="fa fa-cart-plus"></i> 加入購物車</button>
                    <a href="cart.html" class="btn btn-primary btn-lg"><i class="fa fa-shopping-cart"></i> 直接結帳</a>
                </div>

                <div class="product-perks">
                    <span><i class="fa fa-truck"></i> 滿 NT$999 免運費</span>
                    <span><i class="fa fa-undo"></i> 七天無理由退換</span>
                    <span><i class="fa fa-shield-alt"></i> 正品保障</span>
                </div>
            </div>
        </div>

        @if ($product->content)
        <div class="product-content">
            <h3>商品說明</h3>
            {!! $product->content !!}
        </div>
        @endif
    </div>
</div>

<script>
    let cartCount = 3;

    function switchImg(thumb) {
        document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
        thumb.classList.add('active');
        // dataset.big 來自html中的data-big-xxx.jpg
        // src: 圖檔來源路徑
        document.getElementById('main-img').src = thumb.dataset.big
    }

    function changeQty(delta) {
        const input = document.getElementById('qty');
        input.value = Math.min({{ $product->qty }}, Math.max(1, (parseInt(input.value) || 1) + delta));
    }

    function addToCart() {
        cartCount += parseInt(document.getElementById('qty').value) || 1;
        updateCartBadge(cartCount);
        showToast('已加入購物車！');
    }
</script>
@endsection