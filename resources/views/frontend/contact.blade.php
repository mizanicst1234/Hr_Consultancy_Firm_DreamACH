@extends('frontend.layouts.app')

@section('title','HR Advisor - Contact Us')

@section('content')

<section class="internal-hero-strip">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="internal-hero-title">Contact Us</div>
        <div class="breadcrumb-custom">
            Home / Contact
        </div>
    </div>
</section>

<section class="section section-light" id="contacts">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="section-title-sub mb-2">Get In Touch</div>
                <h2 class="section-title-main mb-4">Let’s Talk About Your HR Needs</h2>

                {{-- Static form for now – we’ll wire it to a controller later --}}
                <form method="post" action="#">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter your name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Email</label>
                        <input type="email" class="form-control" name="email" placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" name="subject" placeholder="How can we help?">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="4" name="message" placeholder="Write your message"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary px-4">Send Message</button>
                </form>
            </div>

            <div class="col-lg-5">
                <div class="card card-shadow p-4">
                    <h5 class="mb-3">Office Address</h5>
                    <p class="mb-1"><strong>DreamACH HR Consultancy</strong></p>
                    <p class="mb-1">Mirpur-1, Dhaka, Bangladesh</p>
                    <p class="mb-1">Phone: +880-1318-200636</p>
                    <p class="mb-3">Email: info@example.com</p>

                    <h6 class="mb-2">Follow Us</h6>
                    <p class="mb-0">
                        Facebook / LinkedIn / Other Social Media
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
