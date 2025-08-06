@extends('layouts.front')
@section('content')
@php
$sliders = unserialize($product->gallery);
@endphp
<section id="product-details" class="content">
    <div class="container p-0">
        <div class="row">
            <div class="col-md-7">
                <div class="product-slider">
                    <div class="product-slider-img">
                        <div class="stick-product-img" style="top:0">
                            <div class="product-single-img pl-1">
                                <div class="slider-load">
                                    {!!get_ProductImgLoad($sliders[0],'0')!!}
                                </div>
                            </div>
                            <div>
                                <div class="slider-image">
                                    <ul id="slider-product" class="p-0">
                                        @foreach($sliders as $slider)
                                        <li class="pb-1">
                                            <a href="javascript:void(0)" class="img-preview">
                                                {!!productImgLoadAll($slider,0)!!}
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="product-title p-0">
                    <h1 class="m-0">{{$product->title}}</h1>
                </div>
                <div class="price-box">
                    <span class="prouduct-price">Rs. {!!number_format($product->price)!!}</span>
                    <span class="price-before"><del> Rs. {!!$product->discount/100 * $product->price + $product->price!!}</del></span>
                    @if(isset($product->discount))
                    <span class="ml-2 badge bg-danger align-middle mt-n2 px-3 py-1">Sale</span>
                    @endif
                </div>
                <div class="product-description">
                    <p>
                        {!!$product->description!!}
                    </p>
                </div>
                <div class="product-information mb-4">
                    <div class="accordion-item border-top border-bottom mt-2" id="p-accordion">
                        <div class="accordion-header mb-0">
                            <a class="accordion-button collapsed" href="#p-info" role="button" data-toggle="collapse" data-target="#p-info" aria-expanded="true" aria-controls="p-info">
                                <i class="fas fa-info-circle mr-3"></i>
                                Additional Information</a>
                        </div>
                        <div id="p-info" class="collapse" aria-labelledby="headingOne" data-parent="#p-accordion">
                            <div class="my-2">
                                Some placeholder content for the first accordion panel. This panel is shown by default, thanks to the <code>.show</code> class.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center mb-2">
                    <label class="form-label d-inline-block align-middle my-2 me-3">Share:</label>
                    <a href="#" class="btn btn-light me-2"><i class="fab fa-twitter mr-2"></i>Twitter</a>
                    <a href="#" class="btn btn-light me-2" style="background-color: ;"><i class="fab fa-instagram mr-2"></i>Instagram</a>
                    <a href="#" class="btn btn-light me-2" style="background-color: ;"><i class="fab fa-facebook mr-2"></i>Facebook</a>
                </div>
                <div class="d-flex">
                    <div class="quantity">
                        <button type="button" class="minus">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input class="qty" name="qty" type="text" value="1" />
                        <button type="button" class="plus">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <button type="submit" name="add-to-cart" value="90" class="w-100 add_to_cart_button ">
                        <i class="fas fa-cart-arrow-down mr-3"></i>
                        Add To Cart </button>
                </div>

                <button class="order-now btn btn-square btn-primary w-100">
                    <span>Order Now</span>
                </button>
            </div>
            <div class="col-12">
                <h4>Product Info</h4>
                <div id="more-features">
                    @foreach($product->productFeature as $features)
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <a class="accordion-button btn btn-link btn-block text-left collapsed" href="#collapse{{$loop->iteration}}" type="button" data-toggle="collapse" data-target="#collapse{{$loop->iteration}}" aria-expanded="false" aria-controls="collapseTwo">
                                    {{$features->feature_title}}
                                </a>
                            </h5>
                        </div>
                        <div id="collapse{{$loop->iteration}}" class="collapse" aria-labelledby="headingTwo" data-parent="#more-features">
                            <div class="card-body">
                                <p class="card-text">
                                    {{$features->feature_detail}}
                                </p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@if(Auth::check()) {
@push('body-scripts')
<script>
   // let permalink = "{{$product->permalink}}"
    $('body').on('click', '.add_to_cart_button', function() {
        $.ajax({
            method: 'GET',
            url: ajax_url,
            dataType: "json",
            data: {
                'action': 'cart',
                'qty': $('.qty').val(),
                'permalink' : {!!json_encode($product->permalink)!!}
            },
            success:function(data) {
                var str = "";
                $.each( data, function( key, value ) {
                    console.log(value);
                str += `<div class="dropdown-item d-flex align-items-center border-bottom">
                <div class="pl-2">
                <h6>${value.prod_info.title}</h6>
                <span class="text-accent me-2">Rs .${value.prod_info.price}</span>
                <span class="text-muted">x ${value.quantity}</span>
                </div></div>`;
                });
                $('.cart-container').empty().append(str);
                $('.cart-drop > .dropdown-menu').addClass('show');
            }
        });
    });
</script>
@endpush
@else
@push('body-scripts')
<script>
   // let permalink = "{{$product->permalink}}"
    $('body').on('click', '.add_to_cart_button', function() {
        $.ajax({
            method: 'GET',
            url: ajax_url,
            dataType: "json",
            data: {
                'action': 'cart',
                'qty': $('.qty').val(),
                'permalink' : {!!json_encode($product->permalink)!!}
            },
            success:function(data) {
                var str = "";
                $.each( data.items, function( key, value ) {
                    console.log(value);
                str += `<div class="dropdown-item d-flex align-items-center border-bottom">
                <div class="pl-2">
                <h6>${value.item.title}</h6>
                <span class="text-accent me-2">Rs .${value.item.price}</span>
                <span class="text-muted">x ${value.qty}</span>
                </div></div>`;
                });
                $('.cart-container').empty().append(str);
                $('.cart-drop > .dropdown-menu').addClass('show');
            }
        });
    });
</script>
@endpush
@endif
@endsection