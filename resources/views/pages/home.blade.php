@extends('layouts.app')

@section('title', 'Aimoney')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Nairobi</p>
        <h1>Aimoney</h1>
        <p>Aimoney names a money aim, the amount, the date, and the habit that funds it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Aims</a>
        </div>
        <ul><li><strong>Aim</strong> — stored on each Financial Goals record.</li><li><strong>Amount</strong> — stored on each Financial Goals record.</li><li><strong>By</strong> — stored on each Financial Goals record.</li><li><strong>Habit that funds it</strong> — stored on each Financial Goals record.</li><li><strong>On track</strong> — stored on each Financial Goals record.</li></ul>
    </div>
</section>
@endsection
