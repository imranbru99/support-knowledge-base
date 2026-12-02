@extends('layouts.app')

@section('title', 'Helpwiki')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Helpwiki</h1>
        <p>Helpwiki is an article for customers: the title, the body, and the product it covers.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Articles</a>
        </div>
        <ul><li><strong>Title</strong> — stored on each Knowledge Base record.</li><li><strong>Body</strong> — stored on each Knowledge Base record.</li><li><strong>Product</strong> — stored on each Knowledge Base record.</li><li><strong>Published</strong> — stored on each Knowledge Base record.</li></ul>
    </div>
</section>
@endsection
