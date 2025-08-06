@extends('layouts.dashboard')
@section('content')
<h1 class="h3 mb-3">
    Create Product
</h1>
<div class="col-12 col-lg-12">
    <div class="tab">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item"><a class="nav-link active" href="#product-info" data-bs-toggle="tab" role="tab" aria-selected="true">Information</a></li>
            <li class="nav-item"><a class="nav-link" href="#features" data-bs-toggle="tab" role="tab" aria-selected="false">Features</a></li>
            <li class="nav-item"><a class="nav-link" href="#images" data-bs-toggle="tab" role="tab" aria-selected="false">Images</a></li>
            <li class="nav-item"><a class="nav-link" href="#seo" data-bs-toggle="tab" role="tab" aria-selected="false">Seo</a></li>
        </ul>
        <form action="{{ route('product.store') }}" method="post">
            @csrf
            <div class="tab-content">
                <div class="tab-pane active" id="product-info" role="tabpanel">
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="title">Title</label>
                            <input type="text" name="title" class="form-control" id="title">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="permalink">Permalink</label>
                            <input type="text" name="permalink" class="form-control" id="permalink">
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                <input type="hidden" value="0" name="is_featured" class="form-check-input">
                                <input type="checkbox" value="1" name="is_featured" class="form-check-input">
                                <span class="form-check-label">Is Featured ?</span>
                            </label>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                <input type="hidden" value="0" name="new_product" class="form-check-input">
                                <input type="checkbox" value="1" name="new_product" class="form-check-input">
                                <span class="form-check-label">New Product ?</span>
                            </label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="colors">Colors</label>
                            <select class="product-colors form-control mb-3" multiple="multiple" name="product_colors[]">
                                <option value="1" selected="selected">purple</option>
                            </select>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="is_available">Is Available ?</label>
                            <select class="product-available form-control mb-3" name="product_available">
                                @php
                                $avaibility = ['Expired','Limited'];
                                @endphp
                                @foreach($avaibility as $data)
                                <option value="{!! $data !!}">{!! $data !!}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <!--     <label class="form-label" for="size">Size</label>
                            <select class="product-size form-control mb-3" multiple="multiple" name="product_colors">
                                <option selected="selected">Medium</option>
                                <option>Large</option>
                                <option selected="selected">Small</option>
                            </select>
 -->
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="code">Product Code</label>
                            <input type="text" name="product_code" class="form-control" id="product_code">
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="price">Price</label>
                            <input type="text" name="price" class="form-control" id="price">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="code">Discount</label>
                            <input type="text" name="discount" class="form-control" id="discount">
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="date-of-expiry">Date of Expiry</label>
                            <input type="text" name="date_of_expiry" class=" form-control flatpickr-minimum flatpickr-input" id="date-of-expiry">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="code">Stock</label>
                            <input type="text" name="stock" class="form-control" id="stock">
                        </div>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label">
                                    Category
                                </label>
                                <select class="product-category form-control mb-3" name="category">
                                    <option value="" selected="selected">Select</option>
                                    @foreach($categories as $category)
                                    <option value="{{$category->id}}">{{$category->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">
                                    Multiple Categories
                                </label>
                                <select class="multiple-category form-control mb-3" name="multiple_category[]" multiple="multiple">
                                    @foreach($categories as $category)
                                    <option value="{{$category->id}}">{{$category->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3">
                                <label class="form-label" for="description">Description</label>
                                <textarea class="form-control" id="description" name="description" placeholder="description">
                    </textarea>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="tab-pane" id="features" role="tabpanel">
                    <div class="row">
                        <div class="feature-content">
                            <div class="form-group row" id="rec-">
                                <div class="col-12">
                                    <b><span>SN </span>
                                        <span class="sn">
                                            1
                                        </span>
                                    </b>
                                    <label for="package-detail" class="form-label"> : Feature Title</label>
                                    <input name="feature_title[]" type="text" class="form-control" value="">
                                </div>
                                <div class="col-12">
                                    <label for="package-detail" class="form-label">Feature Description</label>
                                    <textarea name="feature_detail[]" class="form-control" id="product-feature-detail" rows="5"></textarea>
                                </div>
                                <div class="col-12">
                                    <br>
                                    <a href="javascript:void(0);" class="remove-itinerary btn btn-danger btn-lg" data-id="">Remove</a>
                                </div>
                            </div>
                        </div>
                        <a href="javascript:void(0)" id="add-feature" class="btn btn-primary btn-lg" data-added="0">Add</a>

                    </div>

                </div>
                <div class="tab-pane" id="images" role="tabpanel">
                    <div class="feature-image">
                    </div>
                    <br><br>
                    <button type="button" class="btn btn-sm btn-danger mtype" data-mtype="radio" id="image-loadesr" onclick=" loadMediaModel('gally',false,'.feature-image');">
                        Upload Feature Image
                    </button>
                    <div class="product-images">
                    </div>
                    <br><br>
                    <button type="button" class="btn btn-sm btn-danger mb-2 mtype" data-mtype="checkbox" id="imagssse-loader" onclick=" loadMediaModel('gallery[]',true,'.product-images');">
                        Upload Gallery
                    </button>
                </div>
                <div class="tab-pane" id="seo" role="tabpanel">
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="meta-title">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" id="meta-title">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="meta-description">Meta Description</label>
                            <input type="text" name="meta_description" class="form-control" id="meta-description">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="meta-keyword">Meta Keyword</label>
                            <input type="text" name="meta_keyword" class="form-control" id="meta-keyword">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="meta-keyword">Meta Keyword</label>

                            <select class="meta_robot form-control mb-3" name="meta_robot">
                                <option value="noindex,nofollow">No Index, No Follow</option>
                                <option value="all,follow">All, Follow</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <input type="submit" class="mt-3 btn btn-primary" value="Submit">
        </form>
    </div>
</div>
<section class="d-none feature-to-clone">
    <div class="form-group row" id="">
        <div class="col-12">
            <b><span>SN </span>
                <span class="sn">
                </span>
            </b>
            <label for="package-detail" class="form-label"> : Feature Title</label>
            <input name="feature_title[]" type="text" class="form-control">
        </div>
        <div class="col-12">
            <label for="package-detail" class="form-label">Feature Description</label>
            <textarea name="feature_detail[]" class="form-control" id="product-feature-detail" rows="5"></textarea>
        </div>
        <div class="col-12">
            <br>
            <a href="javascript:void(0);" class="remove-itinerary btn btn-danger btn-lg" data-id="0">Remove</a>
        </div>
    </div>
</section>
@endsection