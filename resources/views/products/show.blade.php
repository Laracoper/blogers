@extends('inc.layout')

@section('content')
<h2>one product</h2>
<div class="card" style="width: 18rem;">
  
  <div class="card-body">
    <h5 class="card-title">{{ $product->title }}</h5>
    <p class="card-text">{{ $product->text }}</p>
    
  </div>
</div>
@endsection