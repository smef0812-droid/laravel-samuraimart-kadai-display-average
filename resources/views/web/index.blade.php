@extends('layouts.app')

@section('content')
<div class="row">
   <div class="col-2">
        @component('components.sidebar', ['categories' => $categories, 'major_categories' => $major_categories])
   
       @endcomponent
   </div>
   <div class="col-9">
       <h1>おすすめ商品</h1>
       <div class="row">
  @foreach ($recommend_products as $recommend_product)
            <div class="col-4">
                <a href="{{ route('products.show', $recommend_product) }}">
                    @if ($recommend_product->image !== "")
                    <img src="{{ asset($recommend_product->image) }}" class="img-thumbnail">
                    @else
                    <img src="{{ asset('img/dummy.png')}}" class="img-thumbnail">
                    @endif
                </a>
                <div class="row">
                    <div class="col-12">
                        @php
                            $recommendAvgScore = round($recommend_product->reviews->avg('score') ?? 0, 1);
                            $recommendStarRate = round(($recommend_product->reviews->avg('score') ?? 0) * 2) / 2;
                        @endphp

                        <p class="samuraimart-product-label mt-2">
                            {{ $recommend_product->name }}<br>
                            <label>￥{{ $recommend_product->price }}</label>
                        </p>

                        <div class="samuraimart-product-review-wrapper">
                            <div class="samuraimart-star-rating" data-rate="{{ $recommendStarRate }}"></div>
                            <span class="samuraimart-review-score">{{ $recommendAvgScore }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

       </div>

<div class="d-flex justify-content-between">
            <h1>新着商品</h1>
            <a href="{{ route('products.index', ['sort' => 'id', 'direction' => 'desc']) }}">もっと見る</a>
        </div>
       <div class="row">
         @foreach ($recently_products as $recently_product)
                <div class="col-3">
                    <a href="{{ route('products.show', $recently_product) }}">
                        @if ($recently_product->image !== "")
                            <img src="{{ asset($recently_product->image) }}" class="img-thumbnail">
                        @else
                            <img src="{{ asset('img/dummy.png')}}" class="img-thumbnail">
                        @endif
                    </a>
                    <div class="row">
                        <div class="col-12">
                            @php
                                $recentlyAvgScore = round($recently_product->reviews->avg('score') ?? 0, 1);
                                $recentlyStarRate = round(($recently_product->reviews->avg('score') ?? 0) * 2) / 2;
                            @endphp

                            <p class="samuraimart-product-label mt-2">
                                {{ $recently_product->name }}<br>
                                <label>￥{{ $recently_product->price }}</label>
                            </p>

                            <div class="samuraimart-product-review-wrapper">
                                <div class="samuraimart-star-rating" data-rate="{{ $recentlyStarRate }}"></div>
                                <span class="samuraimart-review-score">{{ $recentlyAvgScore }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
                    
       </div>
   </div>
</div>
@endsection