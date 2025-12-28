<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechBlog - Modern Blog</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            overflow-x: hidden;
        }

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #4facfe, #667eea);
            background-size: 200% 100%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientWave 4s ease infinite;
            letter-spacing: 1px;
        }

        @keyframes gradientWave {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            position: relative;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #667eea;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #667eea;
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
            animation: fadeInUp 1s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            background: linear-gradient(90deg, #fff, #f093fb, #4facfe, #00f2fe, #fff);
            background-size: 200% 100%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientWave 5s ease infinite;
        }

        .hero p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .cta-button {
            display: inline-block;
            padding: 1rem 3rem;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
        }

        .shape {
            position: absolute;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            width: 60px;
            height: 60px;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        .blog-section {
            background: #f8f9fa;
            padding: 5rem 5%;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #333;
            position: relative;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .blog-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
            cursor: pointer;
            animation: slideUp 0.6s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .blog-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: white;
            transition: transform 0.3s;
            position: relative;
            overflow: hidden;
        }

        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
        }

        .blog-image-icon {
            position: relative;
            z-index: 1;
            font-size: 4rem;
        }

        .blog-card:hover .blog-image {
            transform: scale(1.05);
        }

        .blog-content {
            padding: 2rem;
        }

        .blog-category {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-bottom: 1rem;
        }

        .blog-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #333;
        }

        .blog-excerpt {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .blog-meta {
            display: flex;
            justify-content: space-between;
            color: #999;
            font-size: 0.9rem;
        }

        .read-more {
            color: #667eea;
            font-weight: bold;
            text-decoration: none;
            transition: color 0.3s;
        }

        .read-more:hover {
            color: #764ba2;
        }

        footer {
            background: #2d3748;
            color: white;
            padding: 3rem 5%;
            text-align: center;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .social-links a {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: #667eea;
            transform: translateY(-5px);
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .nav-links {
                gap: 1rem;
            }
            
            .blog-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">TechInsights</div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#blog">Blog</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <section class="hero" id="home">
        <div class="floating-shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
        </div>
        <div class="hero-content">
            <h1>Welcome to TechInsights</h1>
            <p>Exploring the Future of Technology</p>
            <a href="#blog" class="cta-button">Explore Articles</a>
        </div>
    </section>

    <section class="blog-section" id="blog">
        <h2 class="section-title">Latest Articles</h2>
        <div class="blog-grid">
            <div class="blog-card">
                <div class="blog-image">
                    <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?w=800&auto=format&fit=crop" alt="AI Development">
                    <div class="blog-image-icon">🚀</div>
                </div>
                <div class="blog-content">
                    <span class="blog-category">Technology</span>
                    <h3 class="blog-title">The Future of AI Development</h3>
                    <p class="blog-excerpt">Discover how artificial intelligence is reshaping the way we build software and interact with technology in our daily lives.</p>
                    <div class="blog-meta">
                        <span>5 min read</span>
                        <a href="#" class="read-more">Read More →</a>
                    </div>
                </div>
            </div>

            <div class="blog-card">
                <div class="blog-image">
                    <img src="https://images.unsplash.com/photo-1517180102446-f3ece451e9d8?w=800&auto=format&fit=crop" alt="Web Design">
                    <div class="blog-image-icon">💡</div>
                </div>
                <div class="blog-content">
                    <span class="blog-category">Innovation</span>
                    <h3 class="blog-title">Web Design Trends 2025</h3>
                    <p class="blog-excerpt">Explore the latest design patterns and user experience principles that are defining modern web applications.</p>
                    <div class="blog-meta">
                        <span>7 min read</span>
                        <a href="#" class="read-more">Read More →</a>
                    </div>
                </div>
            </div>

            <div class="blog-card">
                <div class="blog-image">
                    <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?w=800&auto=format&fit=crop" alt="Cybersecurity">
                    <div class="blog-image-icon">🔒</div>
                </div>
                <div class="blog-content">
                    <span class="blog-category">Security</span>
                    <h3 class="blog-title">Cybersecurity Best Practices</h3>
                    <p class="blog-excerpt">Learn essential security measures to protect your applications and data from emerging threats in the digital landscape.</p>
                    <div class="blog-meta">
                        <span>6 min read</span>
                        <a href="#" class="read-more">Read More →</a>
                    </div>
                </div>
            </div>

            <div class="blog-card">
                <div class="blog-image">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&auto=format&fit=crop" alt="Performance">
                    <div class="blog-image-icon">⚡</div>
                </div>
                <div class="blog-content">
                    <span class="blog-category">Performance</span>
                    <h3 class="blog-title">Optimizing Laravel Applications</h3>
                    <p class="blog-excerpt">Comprehensive guide to boosting your Laravel application's performance with caching, database optimization, and more.</p>
                    <div class="blog-meta">
                        <span>8 min read</span>
                        <a href="#" class="read-more">Read More →</a>
                    </div>
                </div>
            </div>

            <div class="blog-card">
                <div class="blog-image">
                    <img src="https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?w=800&auto=format&fit=crop" alt="UI Design">
                    <div class="blog-image-icon">🎨</div>
                </div>
                <div class="blog-content">
                    <span class="blog-category">Design</span>
                    <h3 class="blog-title">Modern UI Components</h3>
                    <p class="blog-excerpt">Build beautiful, accessible user interfaces with the latest component libraries and design systems.</p>
                    <div class="blog-meta">
                        <span>5 min read</span>
                        <a href="#" class="read-more">Read More →</a>
                    </div>
                </div>
            </div>

            <div class="blog-card">
                <div class="blog-image">
                    <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&auto=format&fit=crop" alt="API Development">
                    <div class="blog-image-icon">🌐</div>
                </div>
                <div class="blog-content">
                    <span class="blog-category">Web Dev</span>
                    <h3 class="blog-title">API Development with Laravel</h3>
                    <p class="blog-excerpt">Master RESTful API development using Laravel's powerful features and best practices for scalable applications.</p>
                    <div class="blog-meta">
                        <span>10 min read</span>
                        <a href="#" class="read-more">Read More →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <h3>Stay Connected</h3>
            <div class="social-links">
                <a href="#">f</a>
                <a href="#">t</a>
                <a href="#">in</a>
                <a href="#">ig</a>
            </div>
            <p>&copy; 2025 TechInsights. All rights reserved.</p>
        </div>
    </footer>

    <script>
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

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'slideUp 0.6s ease forwards';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.blog-card').forEach(card => {
            observer.observe(card);
        });
    </script>
</body>
</html>