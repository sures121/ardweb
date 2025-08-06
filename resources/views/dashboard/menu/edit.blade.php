@extends('layouts.dashboard')
@section('content')
<h1 class="h3 mb-3">
    Create Menu
</h1>
<div class="col-12 col-lg-12">
    <div class="card">
        <div class="card-body">
        <form action="{{ route('menu.update', $menuItem->id) }}" method="post">
            @csrf
            <input name="_method" type="hidden" value="PUT">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label" for="link-type">Link Type</label>
                            <select id="link_type" name="link_type" class="form-control">
                                <option value="0" id="internallink1" @if($menuItem->link_type == 0) selected @endif >Interal Link</option>
                                <option value="1" id="externallink2" @if($menuItem->link_type == 1) selected @endif>External Link</option>
                            </select>
                        </div>
                    </div>
                    <div id="internal_link_group">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label" for="link-from">Link From</label>
                                <select id="link_from" name="link_from" class="form-control" onchange="linkfrom($(this),{!!$menuItem->menu_link!!})">
                                    <option value="Product" id="package" @if($menuItem->dbname == "Product") selected @endif >Package</option>
                                    <option value="Category" id="category" @if($menuItem->dbname == "Category") selected @endif >Category</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label" for="link-to">Link To</label>
                                <select class="form-control" id="linkto" name="link_to">
                                    <option value="">Select</option>
                                    @foreach($val as $value)
                                    <option value="{!!$value->id!!}" @if($value->id == $menuItem->menu_link) selected @endif >{{$value->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label" for="parent-link">Parent Link</label>
                                <select class="form-control" id="linkto" name="parent_link">
                                    <option value="">Select</option>
                                    <?php
                                    echo \App\Models\MenuItem::categoryTree($menuItem->parent_id);
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label" for="custom-class">Custom Class</label>
                            <input type="text" name="custom_class" value="{{$menuItem->menu_class}}" class="form-control" id="custom-class">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label" for="custom-title">Custom Title</label>
                            <input type="text" name="custom_title" value="{{$menuItem->custom_title}}" class="form-control" id="custom-title">
                        </div>
                    </div>
                    <div id="external_link_group" class="col-md-12" style="display:none">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label" for="custom-url">Custom URL</label>
                                <input type="text" name="custom_url" value="{{$menuItem->custom_link}}" class="form-control" id="custom-url">
                            </div>
                        </div>
                    </div>
                </div>
                <input type="submit" class="mt-3 btn btn-primary" value="Submit">
            </form>
        </div>
    </div>
</div>
@endsection