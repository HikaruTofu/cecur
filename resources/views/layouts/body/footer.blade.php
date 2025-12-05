<footer class="modern-footer">
    <div class="container">
        <div class="row">
            <!-- About Column -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h5>About CECUR</h5>
                <p class="mb-3">
                    Center for Climate and Urban Resilience - Leading global research center towards urban resilience.
                </p>
                <div class="social-links">
                    <a href="#" class="me-3"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="me-3"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="me-3"><i class="bi bi-linkedin"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ url('/') }}">Home</a></li>
                    <li class="mb-2"><a href="{{ route('show.about') }}">About</a></li>
                    <li class="mb-2"><a href="{{ route('show.team') }}">Team</a></li>
                    <li class="mb-2"><a href="{{ route('show.project') }}">Projects</a></li>
                </ul>
            </div>

            <!-- Resources -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5>Resources</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('show.news') }}">News</a></li>
                    <li class="mb-2"><a href="{{ route('show.blog') }}">Blog</a></li>
                    <li class="mb-2"><a href="{{ route('show.event') }}">Events</a></li>
                    <li class="mb-2"><a href="{{ route('show.media') }}">Media</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h5>Contact Us</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="bi bi-geo-alt"></i> 
                        Jakarta, Indonesia
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-envelope"></i> 
                        <a href="mailto:info@cecur.id">info@cecur.id</a>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-telephone"></i> 
                        <a href="tel:+62">+62 XXX XXX XXXX</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p class="mb-0">
                &copy; <span id="footer-year">2024</span> CECUR - Center for Climate and Urban Resilience. All rights reserved.
            </p>
        </div>
    </div>
</footer>

<script>
    // Update year dynamically
    document.getElementById('footer-year').textContent = new Date().getFullYear();
</script>