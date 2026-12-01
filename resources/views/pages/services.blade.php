@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Arenapeak offers Arena & Training Tour, Athlete Academy Enrollment, Strength & Conditioning Block, Parent Coach Conference, Recovery & Sports Science Lab, and Summer Elite Camp across Colorado Springs, Monument, Fountain, Manitou Springs & Pikes Peak Region.</p>
        <div class="grid-3">
            @foreach([
                ['arena-training-tour','Arena & Training Tour','https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1600&q=80'],
                ['athlete-academy-enrollment','Athlete Academy Enrollment','https://images.unsplash.com/photo-1461897237936-1d37d5ac5c95?auto=format&fit=crop&w=1600&q=80'],
                ['strength-conditioning-block','Strength & Conditioning Block','https://images.unsplash.com/photo-1517644539941-c7cc4a5c9e03?auto=format&fit=crop&w=1600&q=80'],
                ['parent-coach-conference','Parent Coach Conference','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['recovery-sports-science-lab','Recovery & Sports Science Lab','https://images.unsplash.com/photo-1534438327276-14e5d6d05d48?auto=format&fit=crop&w=1600&q=80'],
                ['summer-elite-camp','Summer Elite Camp','https://images.unsplash.com/photo-1546519633-9e8836e25f98?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
