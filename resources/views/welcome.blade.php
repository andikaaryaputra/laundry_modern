<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanFresh Laundry - Professional Laundry Services</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #1e293b;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 0;
        }

        .logo {
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #475569;
            font-weight: 500;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            color: #0ea5e9;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .cta-button {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3);
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(14, 165, 233, 0.4);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 50%, #0369a1 100%);
            position: relative;
            overflow: hidden;
            padding-top: 80px;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            top: -200px;
            right: -200px;
            animation: float 15s ease-in-out infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -100px;
            left: -100px;
            animation: float 12s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(40px) rotate(180deg); }
        }

        .hero-content {
            position: relative;
            z-index: 1;
            color: white;
            max-width: 700px;
        }

        .hero-content h1 {
            font-size: 4rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            animation: slideUp 0.8s ease-out;
        }

        .hero-content p {
            font-size: 1.25rem;
            line-height: 1.8;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            animation: slideUp 0.8s ease-out 0.2s both;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-buttons {
            display: flex;
            gap: 1.5rem;
            animation: slideUp 0.8s ease-out 0.4s both;
        }

        .btn-primary, .btn-secondary {
            padding: 1rem 2.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-primary {
            background: white;
            color: #0284c7;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-3px);
        }

        /* Section Common Styles */
        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-title p {
            font-size: 1.2rem;
            color: #64748b;
        }

        /* Services Section */
        .services {
            padding: 8rem 0;
            background: #f8fafc;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .service-card {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(14, 165, 233, 0.1);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(14, 165, 233, 0.15);
            border-color: rgba(14, 165, 233, 0.3);
        }

        .service-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            display: inline-block;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .service-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #0f172a;
        }

        .service-card p {
            color: #64748b;
            line-height: 1.7;
        }

        /* Pricing Section */
        .pricing {
            padding: 8rem 0;
            background: white;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .pricing-card {
            background: white;
            padding: 3rem 2rem;
            border-radius: 24px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
            text-align: center;
        }

        .pricing-card.featured {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            color: white;
            border: none;
            transform: scale(1.05);
            box-shadow: 0 20px 50px rgba(14, 165, 233, 0.3);
        }

        .pricing-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
        }

        .pricing-card.featured:hover {
            transform: translateY(-10px) scale(1.07);
        }

        .pricing-card h3 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .price {
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 2rem;
        }

        .pricing-features {
            list-style: none;
            margin-bottom: 2rem;
        }

        .pricing-features li {
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(100, 116, 139, 0.1);
        }

        .pricing-card.featured .pricing-features li {
            border-bottom-color: rgba(255, 255, 255, 0.2);
        }

        .pricing-card .btn-primary {
            width: 100%;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            color: white;
        }

        .pricing-card.featured .btn-primary {
            background: white;
            color: #0284c7;
        }

        /* App Section */
        .app-section {
            padding: 8rem 0;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        }

        .app-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .app-text h2 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .app-text p {
            font-size: 1.2rem;
            line-height: 1.8;
            color: #475569;
            margin-bottom: 2rem;
        }

        .app-buttons {
            display: flex;
            gap: 1rem;
        }

        .app-button {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 2rem;
            background: white;
            border-radius: 16px;
            text-decoration: none;
            color: #0f172a;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .app-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        .app-button span {
            font-size: 2rem;
        }

        .app-mockup {
            width: 100%;
            height: 500px;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            border-radius: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            font-weight: 700;
            box-shadow: 0 30px 60px rgba(14, 165, 233, 0.3);
        }

        /* Testimonials */
        .testimonials {
            padding: 8rem 0;
            background: white;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
        }

        .testimonial-card {
            background: #f8fafc;
            padding: 2.5rem;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .testimonial-rating {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .testimonial-text {
            font-size: 1.1rem;
            line-height: 1.7;
            color: #475569;
            margin-bottom: 1.5rem;
            font-style: italic;
        }

        .testimonial-author {
            font-weight: 600;
            color: #0ea5e9;
        }

        /* Footer */
        .footer {
            background: #0f172a;
            color: white;
            padding: 4rem 0 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-section h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .footer-section p, .footer-section ul li {
            color: #94a3b8;
            line-height: 1.8;
            margin-bottom: 0.5rem;
        }

        .footer-section ul {
            list-style: none;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #94a3b8;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-content p {
                font-size: 1.1rem;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .app-content {
                grid-template-columns: 1fr;
            }

            .app-mockup {
                height: 400px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="#" class="logo">CleanFresh</a>
                <ul class="nav-links">
                    <li><a href="#services">Services</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                    <li><a href="#app">App</a></li>
                    <li><a href="#testimonials">Reviews</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="cta-button">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="cta-button">Login</a>
                    @endauth
                @endif
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Professional Laundry Services</h1>
                <p>Clean, fresh, and delivered to your doorstep. Experience the convenience of premium laundry care.</p>
                <div class="hero-buttons">
                    <a href="#pricing" class="btn-primary">Order Now</a>
                    <a href="#services" class="btn-secondary">Our Services</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>Professional laundry solutions tailored to your needs</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">🧺</div>
                    <h3>Dry Cleaning</h3>
                    <p>Professional dry cleaning for delicate garments, suits, and formal wear with expert care.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">👔</div>
                    <h3>Ironing</h3>
                    <p>Perfectly pressed shirts, pants, and dresses. Professional ironing service for crisp results.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">⚡</div>
                    <h3>Express Service</h3>
                    <p>Same-day service for urgent laundry needs. Fast, reliable, and quality guaranteed.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🚚</div>
                    <h3>Pickup & Delivery</h3>
                    <p>Convenient pickup and delivery service. We come to you, saving your valuable time.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing" id="pricing">
        <div class="container">
            <div class="section-title">
                <h2>Simple Pricing</h2>
                <p>Transparent pricing with no hidden fees</p>
            </div>
            <div class="pricing-grid">
                <div class="pricing-card">
                    <h3>Wash & Fold</h3>
                    <div class="price">$2/kg</div>
                    <ul class="pricing-features">
                        <li>Professional washing</li>
                        <li>Gentle drying</li>
                        <li>Careful folding</li>
                        <li>Free pickup & delivery</li>
                    </ul>
                    <a href="#" class="btn-primary">Choose Plan</a>
                </div>
                <div class="pricing-card featured">
                    <h3>Wash & Iron</h3>
                    <div class="price">$3/kg</div>
                    <ul class="pricing-features">
                        <li>Professional washing</li>
                        <li>Expert ironing</li>
                        <li>Hanger service</li>
                        <li>Free pickup & delivery</li>
                        <li>Same-day service</li>
                    </ul>
                    <a href="#" class="btn-primary">Choose Plan</a>
                </div>
                <div class="pricing-card">
                    <h3>Dry Cleaning</h3>
                    <div class="price">$8/item</div>
                    <ul class="pricing-features">
                        <li>Professional dry cleaning</li>
                        <li>Stain removal</li>
                        <li>Expert pressing</li>
                        <li>Free pickup & delivery</li>
                    </ul>
                    <a href="#" class="btn-primary">Choose Plan</a>
                </div>
            </div>
        </div>
    </section>

    <!-- App Section -->
    <section class="app-section" id="app">
        <div class="container">
            <div class="app-content">
                <div class="app-text">
                    <h2>Download Our App</h2>
                    <p>Manage your laundry orders, track delivery status, and schedule pickups all from your mobile device.</p>
                    <div class="app-buttons">
                        <a href="#" class="app-button">
                            <span>📱</span>
                            <div>
                                <div style="font-size: 0.75rem;">Download on the</div>
                                <div style="font-weight: 700;">App Store</div>
                            </div>
                        </a>
                        <a href="#" class="app-button">
                            <span>📱</span>
                            <div>
                                <div style="font-size: 0.75rem;">Get it on</div>
                                <div style="font-weight: 700;">Google Play</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="app-image">
                    <div class="app-mockup">📱 CleanFresh App</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>What Our Customers Say</h2>
                <p>Trusted by thousands of satisfied customers</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-rating">⭐⭐⭐⭐⭐</div>
                    <p class="testimonial-text">"Excellent service! My clothes come back perfectly clean and pressed. The pickup and delivery is so convenient."</p>
                    <div class="testimonial-author">- Sarah Johnson</div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-rating">⭐⭐⭐⭐⭐</div>
                    <p class="testimonial-text">"Fast, reliable, and professional. I've been using CleanFresh for months and never been disappointed."</p>
                    <div class="testimonial-author">- Mike Chen</div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-rating">⭐⭐⭐⭐⭐</div>
                    <p class="testimonial-text">"The app makes it so easy to schedule pickups. Great service and fair pricing!"</p>
                    <div class="testimonial-author">- Emily Davis</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>CleanFresh Laundry</h3>
                    <p>Professional laundry services with a commitment to quality and customer satisfaction.</p>
                    <div class="social-links">
                        <a href="#" class="social-link">📘</a>
                        <a href="#" class="social-link">📷</a>
                        <a href="#" class="social-link">🐦</a>
                        <a href="#" class="social-link">💼</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Services</h3>
                    <ul>
                        <li>Dry Cleaning</li>
                        <li>Wash & Fold</li>
                        <li>Wash & Iron</li>
                        <li>Express Service</li>
                        <li>Pickup & Delivery</li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p>📞 (555) 123-4567</p>
                    <p>✉️ info@cleanfresh.com</p>
                    <p>📍 123 Laundry Street, Clean City</p>
                </div>
                <div class="footer-section">
                    <h3>Working Hours</h3>
                    <p>Monday - Friday: 8:00 AM - 8:00 PM</p>
                    <p>Saturday: 9:00 AM - 6:00 PM</p>
                    <p>Sunday: 10:00 AM - 4:00 PM</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 CleanFresh Laundry. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add scroll effect to header
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 100) {
                header.style.boxShadow = '0 8px 30px rgba(0, 0, 0, 0.1)';
            } else {
                header.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.05)';
            }
        });
    </script>
</body>
</html>