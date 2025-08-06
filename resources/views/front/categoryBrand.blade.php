@extends('layouts.front')
@section('content')
<?php
$product = $category->items->where('brand_id',$brand->id)->all();


?>
@php
$min = $category->items->where('brand_id',$brand->id)->sortBy('price')->first();
$min =  $min->price;
$max = $category->items->where('brand_id',$brand->id)->sortByDesc('price')->first();
$max = $max->price;
@endphp
<section id="category-details" class="content">
    <div class="container p-0">
        <h1>{!!$brand->title!!}</h1>
        <div class="row">
            <div class="col-md-3">
            <div class="card">
								<div class="card-header border-0 bg-white pl-2">
									<h5 class="card-title mb-0">Filter by price</h5>
								</div>
								<div class="card-body pb-0">
                                <form id="priceform" action="{{URL::current()}}" method="get">
                    <div id="slider"></div>
                                <input type="text"  id="min-price" name="min" class="sliderValue d-none" data-index="0" value="@if(isset($_GET['min'])){{$_GET['min']}}@else {{$min}} @endif" />
                                <input type="text" id="max-price" name="max" class="sliderValue d-none" data-index="1" value="@if(isset($_GET['max'])){{$_GET['max']}}@else {{$max}} @endif" />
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
                            <div class="card">

                            </div>
            </div>
            <div class="col-md-9">
            <div class="card">
								
								<div class="card-body">

								

								</div>
							</div>
                            <div class="row my-3">
                    @foreach($product as $trend)
                    <div class="col-md-4 col-lg-4">
                        <div class="card border-0">
                            <div class="card-img-top">
                                {!!get_attachment($trend->image,1)!!}
                            </div>
                            <div class="card-body py-0">
                                <h6>{!!$trend->title!!}</h6>
                                <div class="price-box">
                                    <span class="prouduct-price">Rs. {!!$trend->price!!}</span>
                                    <span class="price-before"><del> Rs. {!!$trend->discount/100 * $trend->price + $trend->price!!}</del></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</section>
@push('body-scripts')
<script>
    $(document).ready(function() {
        let min = {!!json_encode($min)!!}
        let max = {!!json_encode($max)!!}
        let a = $('#min-price').val();
        let b =$('#max-price').val();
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