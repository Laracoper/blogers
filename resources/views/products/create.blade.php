@extends('inc.layout')

@section('content')
<h2>create product</h2>
<form action="{{ route('products.store') }}" method="post">
    @csrf
    <input type="text" name="title" class="form-control" placeholder="title">
    <input type="text" name="text" class="form-control" placeholder="text">
    <button type="submit" class="btn btn-success">send</button>
</form>
@endsection