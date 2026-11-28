@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ironrift offers CrossFit class WODs, open gym, fundamentals onboarding, personal programming, drop-ins, and youth strength across Columbus and Grandview.</p>
        <div class="grid-3">
            @foreach([
                ['class-wod','Class WOD','https://images.unsplash.com/photo-1517963879433-6ad2b056d944?auto=format&fit=crop&w=1600&q=80'],
                ['open-gym','Open Gym','https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1600&q=80'],
                ['fundamentals','Fundamentals','https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80'],
                ['personal-programming','Personal Programming','https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1600&q=80'],
                ['drop-in','Drop-In','https://images.unsplash.com/photo-1599058945522-28d584b6f14f?auto=format&fit=crop&w=1600&q=80'],
                ['youth-strength','Youth Strength','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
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
