@extends('layouts.dashboard')
@section('content')
<div class="mb-3">
    <h1 class="h3 h3 d-inline align-middle">
        Product List
    </h1>
    <a class="badge bg-primary ms-2"
        href="@if(isset($_GET['trash'])) {{route('product.index')}} @else  {{route('product.index','trash')}} @endif">
        @if(isset($_GET['trash'])) View @else View Trash @endif <i style="width: 12px; height: 12px"
            data-feather="external-link"></i></a>
</div>
@if (session('status'))
<div class="alert alert-success alert-dismissible" role="alert">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    <div class="alert-message">
        {{ session('status') }}
    </div>
</div>
@endif
<div class="col-12">
    <div class="card">
        <input type="hidden" name="ajax_url" id="ajax_url" value="{{ route('product.ajax') }}">
        <div class="card-header">
            <!--  -->
        </div>
        <div class="card-body">
            <div id="datatables-reponsive_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <table id="datatables-reponsive" class="table table-striped dataTable no-footer dtr-inline"
                            style="width: 100%;" aria-describedby="datatables-reponsive_info">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="tablecontents">
                                @foreach($products as $product)
                                <tr class="row1" data-id="{{ $product->id }}">
                                    <td>{!!$loop->iteration!!}</td>
                                    <td>{!!$product->title!!}</td>
                                    <td class="table-action">
                                        <a href="product/{{ $product->id }}/edit"><i class="align-middle me-2"
                                                data-feather="edit"></i> </a>
                                        <form class="d-inline" action="{{route('product.destroy', $product->id)}}"
                                            method="post" onsubmit="return confirm('Do you really want to delete?');">
                                            @csrf
                                            {{ method_field('DELETE') }}
                                            <button type="submit"
                                                class="btn btn-outline-secondary border-0 delete-product">
                                                <i class="" data-feather="trash"></i>
                                            </button>
                                        </form>
                                        <a href="{{url($product->permalink)}}" class=""><i class="align-middle "
                                                data-feather="external-link"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection