@extends('layouts.app')

@section('title', 'Brandbox')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Brandbox</h1>
        <p>Brandbox lists an asset, the format, where the file lives, and if it is current.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Brand</a>
        </div>
        <ul><li><strong>Asset</strong> — stored on each Brand Assets record.</li><li><strong>Format</strong> — stored on each Brand Assets record.</li><li><strong>Where</strong> — stored on each Brand Assets record.</li><li><strong>Current</strong> — stored on each Brand Assets record.</li></ul>
    </div>
</section>
@endsection
