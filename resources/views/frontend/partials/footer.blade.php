<footer id="contacts" class="footer-main mt-5">
    <div class="container">
        <div class="row gy-4">

            <!-- Company Info -->
            <div class="col-md-4">
                <div class="d-flex align-items-center mb-3">
                    <span class="logo-square me-2"></span>
                    <span class="fw-bold text-uppercase">DreamACH HR Consultancy</span>
                </div>

                <ul class="footer-contact ps-0">
                    <li>Mirpur 1<br>Dhaka</li>
                    <li>info@example.com</li>
                    <li>+880-1318-200636</li>
                </ul>
            </div>

            <!-- Links -->
            <div class="col-md-2">
                <div class="footer-title">Links</div>
                <div class="footer-links">
                    <a href="{{ url('/about') }}">About Us</a>
                    <a href="{{ url('/services') }}">Services</a>
                    <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
                    <a href="{{ url('/terms') }}">Terms of Use</a>
                </div>
            </div>

            <!-- Navigate -->
            <div class="col-md-2">
                <div class="footer-title">Navigate</div>
                <div class="footer-links">
                    <a href="{{ url('/') }}">Home</a>
                    <a href="{{ url('/#blog') }}">Blog</a>
                    <a href="#contacts">Contacts</a>
                </div>
            </div>

            <!-- Subscribe -->
            <div class="col-md-4">
                <div class="footer-title">Subscribe</div>
                <p>Enter your email to subscribe to our news and updates by email.</p>
                <form class="mt-3">
                    <input type="email" class="form-control subscribe-input" placeholder="Your email">
                    <button type="submit" class="btn subscribe-btn mt-2">Subscribe</button>
                </form>
            </div>

        </div>

        <!-- Bottom -->
        <div class="footer-bottom text-center mt-4">
            © {{ date('Y') }} DreamACH HR Consultancy — All Rights Reserved &nbsp;&nbsp;|&nbsp;&nbsp; 
            <a href="{{ url('/terms') }}">Terms of Use</a> &nbsp;&amp;&nbsp; 
            <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
        </div>
    </div>
</footer>
