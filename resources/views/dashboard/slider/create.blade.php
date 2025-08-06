@extends('layouts.dashboard')
@section('content')
<h1 class="h3 mb-3">
    Create Slider
</h1>
<div class="col-12 col-lg-12">
    <div class="tab">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item"><a class="nav-link active" href="#category-info" data-bs-toggle="tab" role="tab" aria-selected="true">Information</a></li>
        </ul>
        <form action="{{ route('slider.store') }}" method="post">
            @csrf
            <div class="tab-content">
                <div class="tab-pane active" id="slider-info" role="tabpanel">
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="title">Title</label>
                            <input type="text" name="title" class="form-control" id="title">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="description">Description</label>
                            <input type="text" name="description" class="form-control" id="description">
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <label class="form-label" for="url">URL</label>
                            <input type="text" name="url" class="form-control" id="url">
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3">
                            <label class="form-label" for="image">Image</label>
                            <div class="feature-image">
                            </div>
                            <br><br>
                            <button type="button" class="btn btn-sm btn-danger mtype" data-mtype="radio" id="image-slider" onclick=" loadMediaModel('image',false,'.feature-image');">
                                Upload Feature Image
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <input type="submit" class="mt-3 btn btn-primary" value="Submit">
        </form>
    </div>
</div>
@endsection