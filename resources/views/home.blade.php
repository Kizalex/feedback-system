@extends('layout')

@section('content')

<style>
img:hover {
    transform: scale(1.05);
    transition: 0.5s;
}
</style>


<!-- Hero Slider -->
<div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="{{ asset('images/coffee.webp') }}" class="d-block w-100" alt="Coffee">
            <div class="carousel-caption d-none d-md-block">
                <h1 class="fw-bold">Welcome to UrbanBites Café</h1>
                <p>A cozy spot for students and community members to enjoy great coffee.</p>
                <a href="{{ route('feedback.create') }}" class="btn btn-primary btn-lg">Leave Feedback</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/pastaries.jpg') }}" class="d-block w-100" alt="Pastries">
            <div class="carousel-caption d-none d-md-block">
                <h1 class="fw-bold">Fresh Coffee & Snacks</h1>
                <p>Enjoy a variety of beverages and homemade pastries.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/event2.jpg') }}" class="d-block w-100" alt="Community Event">
            <div class="carousel-caption d-none d-md-block">
                <h1 class="fw-bold">Community Events</h1>
                <p>Art workshops, music nights, and student meetups.</p>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>


<!-- Features / Highlights -->
<div class="container mb-5">
    <h2 class="text-center mb-4">Why Choose UrbanBites?</h2>
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('images/ambiuse.jpg') }}" class="card-img-top" alt="Ambience">
                <div class="card-body">
                    <h5 class="card-title">Cozy Ambience</h5>
                    <p class="card-text">A calm and friendly environment perfect for studying or meeting friends.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('images/coffee and snake.jpg') }}" class="card-img-top" alt="Coffee & Snacks">
                <div class="card-body">
                    <h5 class="card-title">Delicious Coffee & Snacks</h5>
                    <p class="card-text">Freshly brewed coffee, homemade pastries, and healthy snacks for every taste.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('images/event.jpg') }}" class="card-img-top" alt="Events">
                <div class="card-body">
                    <h5 class="card-title">Community Events</h5>
                    <p class="card-text">Art workshops, music nights, and student networking events to make every visit memorable.</p>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="container mb-5">
    <h2 class="text-center mb-4">What Our Guests Say</h2>
    <div class="row justify-content-center">
        <div class="col-md-8">
            @forelse($feedbacks as $fb)
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <p class="card-text">"{{ $fb->message }}"</p>
                        <small class="text-muted">— {{ $fb->name }}</small>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">No feedback yet. Be the first to share!</p>
            @endforelse
        </div>
    </div>
</div>


<footer class="bg-dark text-light pt-5">
    <div class="container">
        <div class="row">

            <!-- About -->
            <div class="col-md-3 mb-4">
                <h5>About UrbanBites</h5>
                <p>A creative café for students and locals. Enjoy great coffee, art, and community events in Jinja City.</p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-3 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a class="text-light" href="{{ route('home') }}">Home</a></li>
                    <li><a class="text-light" href="{{ route('about') }}">About</a></li>
                    <li><a class="text-light" href="{{ route('feedback.create') }}">Feedback</a></li>
                    <li><a class="text-light" href="{{ route('feedback.index') }}">Admin</a></li>
                </ul>
            </div>

            <!-- Opening Hours -->
            <div class="col-md-3 mb-4">
                <h5>Opening Hours</h5>
                <p>Mon-Fri: 7am - 9pm<br>Sat-Sun: 8am - 10pm</p>
            </div>

            <!-- Contact & Social -->
            <div class="col-md-3 mb-4">
                <h5>Contact Us</h5>
                <p>Email: info@urbanbites.com<br>Phone: +256 700 000 000</p>
                <div>
                    <a href="#" class="text-light me-2"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-light me-2"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-light me-2"><i class="bi bi-twitter"></i></a>
                </div>
            </div>

        </div>

        <hr class="bg-light">
        <p class="text-center mb-0">&copy; {{ date('Y') }} UrbanBites Café. All Rights Reserved.</p>
    </div>
</footer>


