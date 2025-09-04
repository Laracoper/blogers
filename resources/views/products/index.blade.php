@extends('inc.layout')

@section('content')
<h2>products</h2>

<a class="btn btn-info" href="{{ route('products.create') }}">create</a>
@foreach ($products as $product)

<div class="card" style="width: 18rem;">
  
  <div class="card-body">
    <h5 class="card-title">{{ $product->title }}</h5>
    <p class="card-text">{{ $product->text }}</p>
    <a href="{{ route('products.show',[$product->id]) }}" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
@endforeach
@endsection