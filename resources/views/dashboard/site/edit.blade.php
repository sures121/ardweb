@extends('layouts.dashboard')
@section('content')
<h1 class="h3 mb-3">
    Site Information
</h1>
<div class="col-12 col-lg-12">
    <div class="tab">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item"><a class="nav-link active" href="#info" data-bs-toggle="tab" role="tab" aria-selected="true">General</a></li>
            <li class="nav-item"><a class="nav-link" href="#social" data-bs-toggle="tab" role="tab" aria-selected="false">Social Link</a></li>
        </ul>
        <form action="{{ route('site.update') }}" method="post">
            @csrf
            <input name="_method" type="hidden" value="PUT">
            <div class="tab-content">
                <div class="tab-pane active" id="info" role="tabpanel">
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="mobile-primary">Mobile Primary</label>
                            <input type="text" name="mobile_primary" class="form-control" id="mobile_primary" value="@if(isset($general->mobile_primary)) {{$general->mobile_primary}} @endif">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="mobile-secondary">Mobile Secondary</label>
                            <input type="text" name="mobile_secondary" class="form-control" id="mobile_secondary" value="@if(isset($general->mobile_secondary)) {{$general->mobile_secondary}} @endif">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="landline">Landline</label>
                            <input type="text" name="landline" class="form-control" id="landline" value="@if(isset($general->landline)) {{$general->landline}} @endif">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="landline">Location</label>
                            <input type="text" name="location" class="form-control" id="location" value="@if(isset($general->location)) {{$general->location}} @endif">
                        </div>
                        <div class="mb-3 col-md-12">
                            <label class="form-label" for="email">Email</label>
                            <input type="text" name="email" class="form-control" id="email" value="@if(isset($general->email)) {{$general->email}} @endif">
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="social" role="tabpanel">
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="fb">Facebook</label>
                            <input type="text" name="facebook" class="form-control" id="facebook" value="@if(isset($social->facebook)) {{$social->facebook}} @endif">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="twitter">Twitter</label>
                            <input type="text" name="twitter" class="form-control" id="twitter" value="@if(isset($social->twitter)) {{$social->twitter}} @endif">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="linkedin">Linkedin</label>
                            <input type="text" name="linkedin" class="form-control" id="linkedin" value="@if(isset($social->linkedin)) {{$social->linkedin}} @endif">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="instagram">Instagram</label>
                            <input type="text" name="instagram" class="form-control" id="instagram" value="@if(isset($social->instagram)) {{$social->instagram}} @endif">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="tiktok">Tiktok</label>
                            <input type="text" name="tiktok" class="form-control" id="tiktok" value="@if(isset($social->tiktok)) {{$social->tiktok}} @endif">
                        </div>

                    </div>
                </div>
            </div>
            <input type="submit" class="mt-3 btn btn-primary" value="Submit">
        </form>
    </div>
</div>
@endsection