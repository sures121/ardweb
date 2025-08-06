@extends('layouts.dashboard')
@section('content')
<h1 class="h3 mb-3">
    Edit Category
</h1>
<div class="col-12 col-lg-12">
    <div class="tab">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item"><a class="nav-link active" href="#category-info" data-bs-toggle="tab" role="tab" aria-selected="true">Information</a></li>
            <li class="nav-item"><a class="nav-link" href="#images" data-bs-toggle="tab" role="tab" aria-selected="false">Images</a></li>
            <li class="nav-item"><a class="nav-link" href="#seo" data-bs-toggle="tab" role="tab" aria-selected="false">Seo</a></li>
        </ul>
        <form action="{{ route('category.update', $category->id) }}" method="post">
            @csrf
            <input name="_method" type="hidden" value="PUT">
            <div class="tab-content">
                <div class="tab-pane active" id="category-info" role="tabpanel">
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="title">Title</label>
                            <input type="text" name="title" value="{{old('title',$category->title)}}" class="form-control" id="title">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="permalink">Permalink</label>
                            <input type="text" name="permalink" value="{{old('title',$category->permalink)}}" class="form-control" id="permalink">
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <label class="form-label">
                                <input type="hidden" value="0" name="is_featured" class="form-check-input">
                                <input type="checkbox" value="1" @if(@$category->is_featured == '1')checked @endif name="is_featured" class="form-check-input">
                                <span class="form-check-label">Is Featured ?</span>
                            </label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                Category
                            </label>
                            <select class="product-category form-control mb-3" name="parent_id">
                                {{!!$categories!!}}
                            </select>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">
                                Multiple Brand
                            </label>
                            <select class="multiple-brand form-control mb-3" name="multiple_brand[]" multiple="multiple">
                                {!!$brand_lists!!}
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3">
                            <label class="form-label" for="description">Description</label>
                            <textarea class="form-control" id="description" name="detail" placeholder="description">
                            {!!$category->description!!}
                        </textarea>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="images" role="tabpanel">
                    <div class="feature-image">
                        <div class="product-img">
                            <input type="hidden" name="image" value="{!!$category->image!!}">
                            {!!get_attachment($category->image,0)!!}
                            <a href="#" class="btn btn-xs btn-danger remove">
                                <span data-feather="delete"></span></a>
                        </div>

                    </div>
                    <br><br>
                    <button type="button" class="btn btn-sm btn-danger mtype add-media" data-mtype="radio" onclick=" loadMediaModel('image',false,'.feature-image');">
                        Upload Feature Image
                    </button>
                    <div class="product-images">
                        <div class="product-img">
                            <input type="hidden" name="icon" value="{!!$category->icon!!}">
                            {!!get_attachment($category->icon,0)!!}
                            <a href="#" class="btn btn-xs btn-danger remove">
                                <span data-feather="delete"></span></a>
                        </div>
                    </div>
                    <br><br>
                    <button type="button" class="btn btn-sm btn-danger mb-2 mtype add-media" data-mtype="radio" onclick=" loadMediaModel('icon',false,'.product-images');">
                        Upload Icon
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
@endsection