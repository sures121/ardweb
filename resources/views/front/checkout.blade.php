@extends('layouts.front')
@section('content')

<?php
$total = 0;
foreach ($items as $item) {
	$total += $item->prodInfo->price * $item->quantity;;
}
?>

<main class="content">
	<div class="container p-0">
		<div class="mb-3">
			<h1 class="h3 d-inline align-middle">Invoice</h1>
		</div>
		<div class="row">
			<div class="col-md-8">
				<div class="card">
					<div class="card-header">
						<h5>User Information</h5>
					</div>
					<div class="card-body">
						<form>
							<div class="row">
								<div class="mb-3 col-md-6">
									<label class="form-label" for="full-name">Full Name</label>
									<input type="text" class="form-control" id="inputEmail4" placeholder="Full Name">
								</div>
								<div class="mb-3 col-md-6">
									<label class="form-label" for="phone-number">Phone Number</label>
									<input type="text" class="form-control" id="phone-number" placeholder="Phone Number">
								</div>
							</div>
							<div class="row">
								<div class="mb-3 col-md-4">
									<label class="form-label" for="region">Region</label>
									<input type="text" class="form-control" id="region">
								</div>
								<div class="mb-3 col-md-4">
									<label class="form-label" for="inputCity">City</label>
									<input type="text" class="form-control" id="inputCity">
								</div>
								<div class="mb-3 col-md-4">
									<label class="form-label" for="inputArea">Area</label>
									<input type="text" class="form-control" id="inputArea">
								</div>
							</div>
							<div class="row">
								<div class="mb-3 col-md-6">
									<label class="form-label" for="street">Building / House No / Floor / Street</label>
									<input type="text" class="form-control" id="street">
								</div>
								<div class="mb-3 col-md-6">
									<label class="form-label" for="inputLocalityy">Colony / Suburb / Locality / Landmark</label>
									<input type="text" class="form-control" id="inputLocality">
								</div>
							</div>
							<div class="row">
								<div class="mb-3 col-md-12">
									<label class="form-label" for="inputAddress">Address</label>
									<input type="text" class="form-control" id="inputAddress" placeholder="1234 Main St">
								</div>
							</div>
							<input type="submit" value="Submit">
						</form>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="card">
					<div class="card-header">
						<h5>Order Summary</h5>
					</div>
					<div class="card-body">
						<table class="table table-sm">
							<thead>
								<tr>
									<th>Description</th>
									<th>Quantity</th>
									<th class="text-end">Amount</th>
								</tr>
							</thead>
							<tbody>
								@foreach($items as $item)
								<tr>
									<td>{{$item->prodInfo->title}}</td>
									<td>{{$item->quantity}}</td>
									<td>{{$item->prodInfo->price}}</td>
								</tr>
								@endforeach
							</tbody>
						</table>
						<ul class="list-group list-group-flush">
							<li class="list-group-item px-0 pb-4">
								<p class="mb-2 font-weight-bold">Items Total <span class="float-right">{!!$total!!}</span></p>
							</li>
							<li class="list-group-item px-0 pb-4">
								<p class="mb-2 font-weight-bold">Delivery Fee <span class="float-right">100</span></p>
							</li>
							<li class="list-group-item px-0 pb-4">
								<p class="mb-2 font-weight-bold">Total <span class="float-right">100</span></p>
							</li>

						</ul>
						<form method="POST" action="{{route('checkout.store')}}">
							@csrf
							<input type="submit" value="Submit">
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>
@endsection