<footer class="cb-footer">
    <div class="container">
        <div class="row g-4 cb-footer-top">
            <div class="col-lg-4">
                <a href="/" class="cb-footer-brand">
                    <span class="cb-footer-icon"><i class="bi bi-mortarboard-fill"></i></span>
                    Campus Bazar
                </a>
                <p class="cb-footer-text">
                    A student-first shop for textbooks, notes, stationery and exam gear.
                    We deliver to hostels and department gates on every campus.
                </p>
                <div class="cb-footer-social">
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="cb-footer-heading">Shop</h6>
                <ul class="cb-footer-links">
                    <li><a href="#">Textbooks</a></li>
                    <li><a href="#">Exam Guides</a></li>
                    <li><a href="#">Stationery</a></li>
                    <li><a href="#">Calculators</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="cb-footer-heading">Support</h6>
                <ul class="cb-footer-links">
                    <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                    <li><a href="#">Delivery Info</a></li>
                    <li><a href="#">Returns</a></li>
                    <li><a href="#">FAQs</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="cb-footer-heading">Stay in the loop</h6>
                <p class="cb-footer-text">Get new stock alerts and student-only discounts.</p>
                <form class="cb-footer-form" onsubmit="return false;">
                    <input type="email" placeholder="Your student email" aria-label="Email">
                    <button type="submit">Join</button>
                </form>
                <p class="cb-footer-note"><i class="bi bi-shield-check"></i> No spam. Unsubscribe any time.</p>
            </div>
        </div>
    </div>
    <div class="cb-footer-bottom">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} Campus Bazar. Built for students.</span>
            <span class="d-flex gap-3">
                <a href="#">Privacy</a>
                <a href="#">Terms</a>
            </span>
        </div>
    </div>
</footer>

<style>
    .cb-footer {
        background: #0B1220;
        color: #94A3B8;
        margin-top: 0;
        font-family: 'Inter', sans-serif;
    }
    .cb-footer-top {
        padding: 3.5rem 0 2.5rem;
    }
    .cb-footer-brand {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 1.35rem;
        color: #fff;
        text-decoration: none;
        margin-bottom: 1rem;
    }
    .cb-footer-icon {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #2563EB, #1E40AF);
        color: #fff;
        font-size: 1.05rem;
    }
    .cb-footer-text {
        font-size: 0.9rem;
        line-height: 1.7;
        color: #94A3B8;
        max-width: 34ch;
    }
    .cb-footer-social {
        display: flex;
        gap: 0.5rem;
        margin-top: 1.1rem;
    }
    .cb-footer-social a {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        background: rgba(255, 255, 255, 0.06);
        color: #CBD5E1;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .cb-footer-social a:hover {
        background: #2563EB;
        color: #fff;
        transform: translateY(-2px);
    }
    .cb-footer-heading {
        color: #fff;
        font-weight: 700;
        font-size: 0.95rem;
        margin-bottom: 1rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .cb-footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.6rem;
    }
    .cb-footer-links a {
        color: #94A3B8;
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.2s ease;
    }
    .cb-footer-links a:hover {
        color: #60A5FA;
    }
    .cb-footer-form {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.75rem;
    }
    .cb-footer-form input {
        flex: 1;
        min-width: 0;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 10px;
        padding: 0.6rem 0.85rem;
        color: #fff;
        font-size: 0.88rem;
    }
    .cb-footer-form input::placeholder {
        color: #64748B;
    }
    .cb-footer-form input:focus {
        outline: none;
        border-color: #3B82F6;
    }
    .cb-footer-form button {
        border: 0;
        border-radius: 10px;
        padding: 0.6rem 1.1rem;
        background: linear-gradient(135deg, #2563EB, #1E40AF);
        color: #fff;
        font-weight: 600;
        font-size: 0.88rem;
    }
    .cb-footer-note {
        font-size: 0.76rem;
        color: #64748B;
        margin: 0.6rem 0 0;
    }
    .cb-footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding: 1.1rem 0;
        font-size: 0.82rem;
        color: #64748B;
    }
    .cb-footer-bottom a {
        color: #64748B;
        text-decoration: none;
    }
    .cb-footer-bottom a:hover {
        color: #94A3B8;
    }
</style>
