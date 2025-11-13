@extends('layout')

@section('content')

<style>
img:hover {
    transform: scale(1.05);
    transition: 0.5s;
}
</style>


<!-- Hero Section -->
<div class="bg-primary text-white text-center py-5 mb-5">
    <h1 class="fw-bold">About UrbanBites Café</h1>
    <p class="lead">A place for coffee, community, and creativity in Jinja City.</p>
</div>

<!-- Mission & Vision Section -->
<div class="container mb-5">
    <div class="row text-center">
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-bullseye fs-1 text-primary mb-3"></i>
                    <h4 class="card-title">Our Mission</h4>
                    <p class="card-text">To provide a welcoming space where students and locals can enjoy quality coffee, connect with others, and participate in creative community events.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-eye fs-1 text-primary mb-3"></i>
                    <h4 class="card-title">Our Vision</h4>
                    <p class="card-text">To become Jinja City's leading creative café, known for exceptional coffee, community engagement, and a vibrant student-friendly environment.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Our History Section -->
<div class="bg-light py-5 mb-5">
    <div class="container">
        <h2 class="text-center mb-4">Our Story</h2>
        <p class="text-center">Founded in 2023, UrbanBites Café began as a small student-friendly coffee shop with a vision to bring the community together. Over the years, we have grown into a hub for creative events, student gatherings, and local art showcases.</p>
        <div class="text-center mt-3">
            <img src="{{ asset('images/coffee and snake.jpg') }}" class="img-fluid rounded shadow-sm" alt="Café History">
        </div>
    </div>
</div>

<!-- Team Section -->
<div class="container mb-5">
    <h2 class="text-center mb-4">Meet Our Team</h2>
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="{{ asset('images/event.jpg') }}" class="card-img-top rounded-circle mx-auto mt-3" style="width:150px;height:150px;" alt="Team Member">
                <div class="card-body">
                    <h5 class="card-title">Alice Kizza</h5>
                    <p class="text-muted">Founder & CEO</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="{{ asset('images/event2.jpg') }}" class="card-img-top rounded-circle mx-auto mt-3" style="width:150px;height:150px;" alt="Team Member">
                <div class="card-body">
                    <h5 class="card-title">John Mwesigwa</h5>
                    <p class="text-muted">Head Barista & Events Coordinator</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="{{ asset('images/event.jpg') }}" class="card-img-top rounded-circle mx-auto mt-3" style="width:150px;height:150px;" alt="Team Member">
                <div class="card-body">
                    <h5 class="card-title">Grace Namutebi</h5>
                    <p class="text-muted">Community Manager</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gallery / Media Section -->
<div class="bg-light py-5 mb-5">
    <div class="container">
        <h2 class="text-center mb-4">Gallery</h2>
        <div class="row g-3">
            <div class="col-md-4">
                <img src="{{ asset('images/pastaries.jpg') }}" class="img-fluid rounded shadow-sm" alt="Gallery 1">
            </div>
            <div class="col-md-4">
                <img src="{{ asset('images/ambiuse.jpg') }}" class="img-fluid rounded shadow-sm" alt="Gallery 2">
            </div>
            <div class="col-md-4">
                <img src="{{ asset('images/coffee and snake.jpg') }}" class="img-fluid rounded shadow-sm" alt="Gallery 3">
            </div>
        </div>
    </div>
</div>

<!-- Call to Action Section -->
<div class="py-5 text-center text-white" style="background-color:#343a40;">
    <h2>Join Us at UrbanBites Café</h2>
    <p>Experience coffee, community, and creativity all in one place!</p>
    <a href="{{ route('feedback.create') }}" class="btn btn-warning btn-lg fw-bold">Leave Us a Message</a>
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
@endsection
