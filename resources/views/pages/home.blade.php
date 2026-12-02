@extends('layouts.app')

@section('title', 'Timeline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Auckland</p>
        <h1>Timeline</h1>
        <p>Timeline is a bar: the name, the start, the end, and whether it slipped.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Timeline</a>
        </div>
        <ul><li><strong>Bar</strong> — stored on each Project Timeline record.</li><li><strong>Start</strong> — stored on each Project Timeline record.</li><li><strong>End</strong> — stored on each Project Timeline record.</li><li><strong>Slipped</strong> — stored on each Project Timeline record.</li></ul>
    </div>
</section>
@endsection
