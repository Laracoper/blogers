@extends('inc.layout')

@section('content')
<h2>one post</h2>

    <div class="card bg-success">
        <p>{{ $post->title }}</p>
        <p>{{ $post->desc }}</p>
        <form action="{{ route('posts.destroy',[$post->slug]) }}" method="post">
            @csrf
            @method('delete')
            <button class="btn btn-danger" type="submit">delete</button>
        </form>
    </div>
@endsection
    

