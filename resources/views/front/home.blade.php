@extends('layouts.front')
@section('content')
<div class="home-carousels ">
    @foreach($slider as $sliders)
    <div class="carousel">
        {!!get_original($sliders->image)!!}
        <div class="carousel-content text-white position-absolute slide-content col-lg-4 d-none d-sm-block">
            <h2>New Men's Accessories</h2>
            <span class="d-block font-weight-bold">Hats & Caps, Sunglasses, Bags & much more...</span>
            <div class="carousel-link">
                <a class="btn btn-primary mt-2 px-4" href="#" tabindex="0">Shop Now
                    <i class="fas fa-chevron-right fa-xs"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
<section id="trending-products" class="pt-5">
    <div class="container-fluid">
        <div class="section-title pl-3 ml-5">
            <h3>Trending Product</h3>
        </div>
        <div class="trending-list mx-5">
            @foreach($trends as $trend)
            <div class="col-12 col-md-3 col-lg-3">
                <div class="card">
                    <div class="card-img-top">
                        {!!get_attachment($trend->image,1)!!}
                    </div>
                    <div class="card-header">
                        <a href="{{url($trend->permalink)}}">{!!$trend->title!!}</a>
                        <div class="price-box">
                            <span class="prouduct-price">Rs. {!!$trend->price!!}</span>
                            <span class="price-before"><del> Rs. {!!$trend->discount/100 * $trend->price +
                                    $trend->price!!}</del></span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<section id="deals" class="py-5">
    <div class="container-fluid">
        <div class="section-title pl-3 ml-5">
            <h3>Seal The Deal</h3>
        </div>
        <div class="deal-list pl-5" style="margin-left: 15px;">
            @foreach($trends as $trend)
            <div class="mr-3">
                <div class="card border-0">
                    <div class="row no-gutters">
                        <div class="col-auto">
                            {!!get_attachment($trend->image,1)!!}
                        </div>

                        <div class="col my-auto">
                            <div class="card-block px-2">
                                <div class="text-muted">{!!$trend->categoryInfo->title!!}</div>
                                <a href="{{url($trend->permalink)}}" class="card-title mb-1">{!!$trend->title!!}</a>
                                <br>
                                <span class="fa fa-star fa-xs checked"></span>
                                <span class="fa fa-star fa-xs checked"></span>
                                <span class="fa fa-star fa-xs checked"></span>
                                <span class="fa fa-star fa-xs checked"></span>
                                <span class="fa fa-star fa-xs checked"></span>
                                <div class="price-box">
                                    <span class="prouduct-price">Rs. {!!$trend->price!!}</span>
                                    <span class="price-before"><del> Rs. {!!$trend->discount/100 * $trend->price +
                                            $trend->price!!}</del></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@foreach($categories as $category)
<section class="py-5 featured-header">
    <div class="container-fluid">
        <div class="section-title pl-3 ml-5">
            <h3>{!!$category->title!!}</h3>
        </div>
        <div class="row ml-5">
            <div class="col-md-3">
                <img src="https://dummyimage.com/300x375/2b1e02/fff.png&text=Category" alt="">
            </div>
            <div class="col-md-8  mt-3">
                <div class="featured-category">
                    @foreach($category->productHome as $product)
                    <div class="card">
                        <div class="card-img-top">
                            {!!get_attachment($product->image,1)!!}
                        </div>
                        <div class="card-header mt-3">
                            <h6>
                                <a href="{{url($product->permalink)}}">
                                    {!!$product->title!!}
                                </a>
                            </h6>
                            <div class="price-box">
                                <span class="prouduct-price">Rs. {!!$product->price!!}</span>
                                <span class="price-before"><del> Rs. {!!$product->discount/100 * $product->price +
                                        $product->price!!}</del></span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endforeach
@endsection