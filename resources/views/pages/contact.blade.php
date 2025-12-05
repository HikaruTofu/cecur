@extends('layouts.master_home')

@section('home_content')

<div class="container" style="margin-top: 120px;">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto text-center" data-aos="fade-up">
            <h1 class="display-3 text-gradient mb-4">Get in Touch</h1>
            <p class="lead">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>
    </div>

    <div class="row">
        <!-- Contact Form -->
        <div class="col-lg-7 mb-4">
            <div class="bento-card" data-aos="fade-right">
                <h3 class="mb-4">Send us a Message</h3>
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.form') }}" id="contact-form">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required
                               style="border-radius: var(--border-radius-sm); padding: 12px;">
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" required
                               style="border-radius: var(--border-radius-sm); padding: 12px;">
                    </div>

                    <div class="mb-4">
                        <label for="subject" class="form-label">Subject *</label>
                        <input type="text" class="form-control" id="subject" name="subject" required
                               placeholder="What is your message about?"
                               style="border-radius: var(--border-radius-sm); padding: 12px;">
                    </div>

                    <div class="mb-4">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="tel" class="form-control" id="phone" name="phone"
                               style="border-radius: var(--border-radius-sm); padding: 12px;">
                    </div>

                    <div class="mb-4">
                        <label for="message" class="form-label">Message *</label>
                        <textarea class="form-control" id="message" name="message" rows="6" required
                                  style="border-radius: var(--border-radius-sm); padding: 12px;"></textarea>
                    </div>

                    <button type="submit" class="btn-modern btn-primary-modern w-100">
                        Send Message <i class="bi bi-send ms-2"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="col-lg-5">
            <div class="bento-card mb-4" data-aos="fade-left" data-aos-delay="100">
                <h4 class="mb-4">Contact Information</h4>
                
                <div class="mb-4">
                    <h6 class="mb-2"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Address</h6>
                    <p class="text-muted mb-0">Jakarta, Indonesia</p>
                </div>

                <div class="mb-4">
                    <h6 class="mb-2"><i class="bi bi-envelope-fill text-primary me-2"></i> Email</h6>
                    <p class="text-muted mb-0">
                        <a href="mailto:info@cecur.id">info@cecur.id</a>
                    </p>
                </div>

                <div class="mb-4">
                    <h6 class="mb-2"><i class="bi bi-telephone-fill text-primary me-2"></i> Phone</h6>
                    <p class="text-muted mb-0">+62 XXX XXX XXXX</p>
                </div>

                <div>
                    <h6 class="mb-3"><i class="bi bi-share-fill text-primary me-2"></i> Follow Us</h6>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-primary btn-sm">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="btn btn-info btn-sm">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-primary btn-sm">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="#" class="btn btn-danger btn-sm">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Office Hours -->
            <div class="bento-card" data-aos="fade-left" data-aos-delay="200">
                <h5 class="mb-3"><i class="bi bi-clock-fill text-primary me-2"></i> Office Hours</h5>
                <p class="mb-2"><strong>Monday - Friday:</strong> 9:00 AM - 5:00 PM</p>
                <p class="mb-0 text-muted">Closed on weekends and public holidays</p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .form-control:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(32, 87, 143, 0.1);
    }
    
    .form-label {
        font-weight: 600;
        color: var(--neutral-dark);
    }
</style>
@endpush