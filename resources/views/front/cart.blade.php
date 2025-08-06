@extends('layouts.front')
@section('content')
@php
$total = 0;
@endphp
<section id="cart-detail" class="content">
    <div class="cart-header">
        <div class="container justify-content-between d-flex p-0">

            <nav aria-label="breadcrumb" class="float-right order-lg-2">
                <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                    <li class="breadcrumb-item"><a class="text-nowrap" href="{{url('/')}}"><i class="fas fa-home"></i> Home</a></li>
                    <li class="breadcrumb-item text-nowrap active" aria-current="page">Cart</li>
                </ol>
            </nav>
            <div class="text-left order-lg-1">
                <h1 class="mb-0">Your cart</h1>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <section class="col-md-8 p-0">
                    <div class="d-flex justify-content-between">
                        <h2>Products</h2>
                    </div>
                    <form action="{{route('cart.update')}}" method="post">
                        @csrf
                        <input name="_method" type="hidden" value="PUT">
                        @foreach($carts as $key => $cart)
                        @php
                        $total += $cart->prodInfo->price * $cart->quantity;
                        @endphp
                        <div class="d-sm-flex justify-content-between align-items-center my-2 pb-3 border-bottom">
                            <div class="d-block d-sm-flex align-items-center text-center text-sm-left"><a class="d-inline-block flex-shrink-0 mx-auto mr-sm-4" href="shop-single-v1.html">{!!get_attachment($cart->prodInfo->image,0)!!}</a>
                                <div class="pt-2">
                                    <h3 class="product-title mb-2"><a href="shop-single-v1.html">{!!$cart->prodInfo->title!!}</a></h3>
                                    <div class="fs-sm"><span class="text-muted me-2">Size:</span>8.5</div>
                                    <div class="fs-sm"><span class="text-muted me-2">Color:</span>White &amp; Blue</div>
                                    <div class="price-box">
                                        <span class="product-price">{!!$cart->prodInfo->price!!}</span>
                                        <span class="price-before"><del> Rs. {!!$cart->prodInfo->discount/100 * $cart->prodInfo->price + $cart->prodInfo->price!!}</del></span>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-2 pt-sm-0 ps-sm-3 mx-auto mx-sm-0 text-center text-sm-start" style="max-width: 9rem;">
                                <label class="form-label" for="quantity1">Quantity</label>
                                <input class="form-control" name="quantity[]" type="number" id="quantity1" min="1" value="{{$cart->quantity}}">
                                <button class="btn btn-link px-0 text-danger remove-cart-product" type="button" data-permalink="{{$cart->prodInfo->permalink}}" onclick="javascript:void(0)"><i class="far fa-times-circle"></i><span class="fs-sm"> Remove</span></button>
                            </div>
                        </div>
                        @endforeach
                        <input type="submit" value="Submit" class="btn btn-primary">
                    </form>
                </section>

                <aside class="col-md-4">
                    <div class="bg-white rounded-3 shadow-lg p-4 border border-dark">
                        <div class="py-2 px-xl-2">
                            <div class="text-center border-bottom">
                                <h2 class="h6 mb-3 pb-1">Total</h2>
                                <h3 class="fw-normal">Rs. {{$total}}</h3>
                            </div>
                            <!-- <form action="{{route('checkout.index')}}" method="GET">
                                <div class="shipping mb-4">
                                    <div class="accordion-item border-bottom mt-2" id="accordion">
                                        <div class="accordion-header mb-0">
                                            <a class="accordion-button collapsed" href="#shipping-info" role="button" data-toggle="collapse" data-target="#shipping-info" aria-expanded="false" aria-controls="shipping-info">
                                                Additional Information</a>
                                        </div>
                                        <div id="shipping-info" class="collapse" aria-labelledby="headingOne" data-parent="#accordion" style="">
                                            <div class="my-2">
<input type="text" name="location">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="submit" value="Submit">
                            </form> -->
                            <div class="text-center mt-3">
											<a href="{{route('checkout.index')}}" class="btn btn-md btn-primary">Proceed to Checkout</a>
										</div>
                        </div>
                        <div></div>
                    </div>
                </aside>

            </div>
        </div>
    </div>

</section>
@endsection