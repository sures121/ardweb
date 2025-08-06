@extends('layouts.front')
@section('content')
@php
$min = $category->items->sortBy('price')->first();
$min = $min->price;
$max = $category->items->sortByDesc('price')->first();
$max = $max->price;
@endphp
<section id="category-details" class="content">
    <div class="container p-0">
        <h1>{!!$category->title!!}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb pl-0 py-0">
                {!!\App\Models\Category::breadcrumb($category->id, $category->parent_id)!!}
                <li class="breadcrumb-item active" aria-current="page">{{$category->title}}</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header border-0 bg-white pl-2">
                        <h5 class="card-title mb-0">Filter by price</h5>
                    </div>
                    <div class="card-body pb-0">
                        <form id="priceform" action="{{url($category->permalink)}}" method="get">
                            <div id="slider"></div>
                            <input type="text" id="min-price" name="min" class="sliderValue d-none" data-index="0"
                                value="@if(isset($_GET['min'])){{$_GET['min']}}@else {{$min}} @endif" />
                            <input type="text" id="max-price" name="max" class="sliderValue d-none" data-index="1"
                                value="@if(isset($_GET['max'])){{$_GET['max']}}@else {{$max}} @endif" />
                            <br />
                        </form>
                    </div>
                    <div class="card-footer border-0 bg-white pl-2">
                        <div class="price-label">
                            Price:
                            Rs
                            <span class="from sliderValue" data-index="0">
                                @if(isset($_GET['min'])){{$_GET['min']}}@else {{$min}} @endif
                            </span>
                            -- Rs
                            <span class="to sliderValue" data-index="1">
                                @if(isset($_GET['max'])){{$_GET['max']}}@else {{$max}} @endif
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card mt-4">
                    <div class="card-header border-0 bg-white pl-2">
                        <h5 class="card-title mb-0">Card with links</h5>
                    </div>
                    <ul class="list-group list-group-flush pb-0">
                        @foreach($category->category_brand as $brand)
                        <li class="list-group-item pl-2">
                            <a href="{{URL::current()}}{{'/'}}{{$brand->permalink}}">{{$brand->title}}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card">

                    <div class="card-body">
                        <form class="woocommerce-ordering" method="get">
                            <select name="orderby" class="orderby" aria-label="Shop order">
                                <option value="menu_order" selected="selected">Default sorting</option>
                                <option value="popularity">Sort by popularity</option>
                                <option value="rating">Sort by average rating</option>
                                <option value="date">Sort by latest</option>
                                <option value="price">Sort by price: low to high</option>
                                <option value="price-desc">Sort by price: high to low</option>
                            </select>
                            <input type="hidden" name="paged" value="1">
                        </form>


                    </div>
                </div>
                @if(isset($_GET['min']) && isset($_GET['max']))
                <div class="row my-3">
                    @foreach($category->items->whereBetween('price',[$_GET['min'],$_GET['max']]) as $trend)
                    <div class="col-md-4 col-lg-4">
                        <div class="card border-0">
                            <div class="card-img-top">
                                {!!get_attachment($trend->image,1)!!}
                            </div>
                            <div class="card-body py-0">
                                <h6>{!!$trend->title!!}</h6>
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
                @else
                <div class="row my-3">
                    @foreach($category->items as $trend)
                    <div class="col-md-4 col-lg-4">
                        <div class="card border-0">
                            <div class="card-img-top">
                                {!!get_attachment($trend->image,1)!!}
                            </div>
                            <div class="card-body py-0">
                                <h6>{!!$trend->title!!}</h6>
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
                @endif
            </div>
        </div>
    </div>
</section>
@push('body-scripts')
<script>
$(document).ready(function() {
    let min = {
        !!json_encode($min) !!
    }
    let max = {
        !!json_encode($max) !!
    }
    let a = $('#min-price').val();
    let b = $('#max-price').val();
    $("#slider").slider({
        range: true,
        min: min,
        max: max,
        step: 100,
        values: [a, b],
        slide: function(event, ui) {
            for (var i = 0; i < ui.values.length; ++i) {
                $("input.sliderValue[data-index=" + i + "]").val(ui.values[i]);
                $(".sliderValue[data-index=" + i + "]").text(ui.values[i]);
            }
        },
        change: function(event, ui) {
            $("#priceform").submit();

        }
    });
});
</script>
@endpush
@endsection