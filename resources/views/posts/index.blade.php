@extends('inc.layout')
@section('content')
<h2>all posts</h2>


<h3>create</h3>
<form action="{{ route('posts.store') }}" method="post" class="mb-5">
    @csrf
    <input type="text" name="title" placeholder="title" class="form-control mb-3">
    <!-- <input type="text" name="slug" placeholder="slug"> -->
    <textarea name="desc" class="form-control mb-3"></textarea>
    <button class="btn btn-primary" type="submit">send</button>
</form>

@if ($posts)
<div class="cards d-flex flex-wrap gap-2">
    @foreach ($posts as $post)
    <div class="card bg-info p-2" style="width: 15rem;">
        <p>{{ $post->title }}</p>
        <p><a href="{{ route('posts.show',[$post->slug]) }}">показать...</a></p>
    </div>
    @endforeach
</div>

@endif


@endsection