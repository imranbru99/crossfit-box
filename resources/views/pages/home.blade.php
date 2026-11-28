@extends('layouts.app')

@section('title', 'Ironrift CrossFit')
@section('meta_description', 'Class WODs, open gym blocks, and fundamentals with programmed cycles — Columbus athletes get clear class caps and barbells that are logged, not scattered.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ironrift<br>CrossFit</h1>
        <p>Class WODs, open gym blocks, and fundamentals with programmed cycles — Columbus athletes get clear class caps and barbells that are logged, not scattered.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a fundamentals intro</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View class schedule</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ironrift offers CrossFit class WODs, open gym, fundamentals onboarding, personal programming, drop-ins, and youth strength across Columbus and Grandview.</p>
        <div class="grid-3">
            @foreach([
                ['class-wod','Class WOD','Coached workouts with caps.','https://images.unsplash.com/photo-1517963879433-6ad2b056d944?auto=format&fit=crop&w=1600&q=80'],
                ['fundamentals','Fundamentals','Onboarding before class WODs.','https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1600&q=80'],
                ['open-gym','Open Gym','Supervised self-directed blocks.','https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Columbus trains at Ironrift</h2>
        <p class="lede">Coaches who publish class caps, barbell counts, and programming notes before the 5am rush.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Class capacity</h3>
                <p>WODs close when the floor is full — no mystery waitlists.</p>
            </div>
            <div class="panel">
                <h3>Barbell inventory</h3>
                <p>Bars and bumpers are scanned against the class plan.</p>
            </div>
            <div class="panel">
                <h3>ERP-run memberships</h3>
                <p>Dues, drop-ins, and invoices sit next to the whiteboard.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ironrift ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>162</strong> Active members</div>
                    <div class="metric"><strong>$112k</strong> Pipeline</div>
                    <div class="metric"><strong>28</strong> Classes/week</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
