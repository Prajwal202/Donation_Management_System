<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Sphere  - Future of Philanthropy</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;400;700&display=swap');

        :root {
            --primary-color: #00ffff;
            --secondary-color: #ff00ff;
            --tertiary-color: #ffff00;
            --bg-color: #050515;
            --text-color: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            overflow-x: hidden;
        }

        .container {
            width: 80%;
            margin: auto;
            overflow: hidden;
        }

        /* Neon text effect */
        .neon-text {
            text-shadow: 0 0 5px var(--primary-color),
                         0 0 10px var(--primary-color),
                         0 0 20px var(--primary-color),
                         0 0 40px var(--primary-color);
        }

        /* Navigation */
        nav {
            background: rgba(5, 5, 21, 0.8);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        nav .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
        }

        .nav-links a {
            color: var(--text-color);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-links a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .nav-links a:hover::before {
            left: 100%;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            text-align: center;
            z-index: 1;
        }

        .hero h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 4rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .cta-button {
            background: linear-gradient(45deg, var(--secondary-color), var(--tertiary-color));
            color: var(--bg-color);
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .cta-button:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px var(--secondary-color);
        }

        /* 3D Animated Background */
        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            background-color: var(--bg-color);
            background-image: url("");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: 50% 50%;
        }

        /* Features Section */
        .features {
            padding: 5rem 0;
            perspective: 1000px;
        }

        .features h2 {
            text-align: center;
            font-size: 3rem;
            margin-bottom: 3rem;
            color: var(--primary-color);
            font-family: 'Orbitron', sans-serif;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            transition: all 0.5s ease;
            transform-style: preserve-3d;
        }

        .feature-card:hover {
            transform: rotateY(10deg) rotateX(10deg);
            box-shadow: 0 15px 30px rgba(0, 255, 255, 0.2);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--tertiary-color);
        }

        /* About Us Section */
        .about-us {
            padding: 5rem 0;
            background: linear-gradient(45deg, var(--bg-color), #0a0a2a);
        }

        .about-us h2 {
            text-align: center;
            font-size: 3rem;
            margin-bottom: 3rem;
            color: var(--primary-color);
            font-family: 'Orbitron', sans-serif;
        }

        .about-content {
            display: flex;
            align-items: center;
            gap: 3rem;
        }

        .about-image {
            flex: 1;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.3);
        }

        .about-image img {
            width: 100%;
            height: auto;
            transition: transform 0.5s ease;
        }

        .about-image:hover img {
            transform: scale(1.05);
        }

        .about-text {
            flex: 1;
        }

        /* Footer */
        footer {
            background: rgba(5, 5, 21, 0.9);
            padding: 2rem 0;
            text-align: center;
        }

        .social-links {
            margin-bottom: 1rem;
        }

        .social-links a {
            color: var(--text-color);
            font-size: 1.5rem;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: var(--primary-color);
        }

        /* Holographic Effect */
        .holographic {
            background: linear-gradient(45deg, 
                var(--primary-color), 
                var(--secondary-color), 
                var(--tertiary-color), 
                var(--primary-color));
            background-size: 400% 400%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradient 15s ease infinite;
        }

        @keyframes gradient {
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .about-content {
                flex-direction: column;
            }
            .hero h1 {
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>
    <nav>
        <div class="container">
            <div class="logo neon-text">DMS</div>
            <div class="nav-links">
                <a href="#features">Features</a>
              <a href="View/client/index.php" id="loginBtn">Login</a>
                <a href="View/auth/register.php" id="registerBtn">Register</a>
                <a href="View/admin/index.php" id="adminBtn">Admin</a>
                <a href="View/organization/index.php" id="adminBtn">Organization</a>
            </div>
        </div>
    </nav>

    <div id="particles-js"></div>

    <section class="hero">
        <div class="hero-content">
            <h1 class="holographic">Welcome to DMS </h1>
            <p>Revolutionizing global philanthropy through cutting-edge technology</p>
            <button class="cta-button">Join the Future of Giving</button>
        </div>
    </section>

    <section id="features" class="features">
        <div class="container">
            <h2 class="neon-text">Our Futuristic Features</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-globe-americas"></i></div>
                    <h3>Global Impact Visualization</h3>
                    <p>Experience real-time 3D mapping of your global impact.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-lock"></i></div>
                    <h3>Quantum-Secure Donations</h3>
                    <p>State-of-the-art quantum encryption for unparalleled security.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>AI-Powered Impact Forecasting</h3>
                    <p>Predictive analytics to maximize the effect of every contribution.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-users"></i></div>
                    <h3>Holographic Community Meetings</h3>
                    <p>Connect with global changemakers in immersive 3D environments.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about-us" class="about-us">
        <div class="container">
            <h2 class="neon-text">About Our Vision</h2>
            <div class="about-content">
                <div class="about-image">
                    <img src="team.jpg" alt="DMS Future Vision">
                </div>
                <div class="about-text">
                    <p>DMS  is at the forefront of philanthropic innovation, harnessing the power of advanced AI, blockchain, and quantum technologies to create a seamless, transparent, and deeply impactful giving experience.</p>
                    <p>Our mission is to break down global barriers, allowing individuals to make precise, meaningful contributions to causes they care about, all while experiencing the tangible results of their generosity in real-time.</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="social-links">
                <a href="#" aria-label="Holo-Facebook"><i class="fab fa-facebook"></i></a>
                <a href="#" aria-label="Quantum-Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="NeuroGram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="MetaLinked"><i class="fab fa-linkedin"></i></a>
            </div>
            <p>&copy; DMS. Empowering the Future of Global Giving.</p>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/particles.js/2.0.0/particles.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            // Particle.js Configuration
            particlesJS("particles-js", {
                "particles": {
                    "number": {
                        "value": 80,
                        "density": {
                            "enable": true,
                            "value_area": 800
                        }
                    },
                    "color": {
                        "value": "#ffffff"
                    },
                    "shape": {
                        "type": "circle",
                        "stroke": {
                            "width": 0,
                            "color": "#000000"
                        },
                        "polygon": {
                            "nb_sides": 5
                        }
                    },
                    "opacity": {
                        "value": 0.5,
                        "random": false,
                        "anim": {
                            "enable": false,
                            "speed": 1,
                            "opacity_min": 0.1,
                            "sync": false
                        }
                    },
                    "size": {
                        "value": 3,
                        "random": true,
                        "anim": {
                            "enable": false,
                            "speed": 40,
                            "size_min": 0.1,
                            "sync": false
                        }
                    },
                    "line_linked": {
                        "enable": true,
                        "distance": 150,
                        "color": "#ffffff",
                        "opacity": 0.4,
                        "width": 1
                    },
                    "move": {
                        "enable": true,
                        "speed": 6,
                        "direction": "none",
                        "random": false,
                        "straight": false,
                        "out_mode": "out",
                        "bounce": false,
                        "attract": {
                            "enable": false,
                            "rotateX": 600,
                            "rotateY": 1200
                        }
                    }
                },
            }, "interactivity": {
        "detect_on": "canvas",
        "events": {
            "onhover": {
                "enable": true,
                "mode": "repulse"
            },
            "onclick": {
                "enable": true,
                "mode": "push"
            },
            "resize": true
        },
        "modes": {
            "grab": {
                "distance": 400,
                "line_linked": {
                    "opacity": 1
                }
            },
            "bubble": {
                "distance": 400,
                "size": 40,
                "duration": 2,
                "opacity": 8,
                "speed": 3
            },
            "repulse": {
                "distance": 200,
                "duration": 0.4
            },
            "push": {
                "particles_nb": 4
            },
            "remove": {
                "particles_nb": 2
            }
        }
    },
    "retina_detect": true
});

// 3D Tilt Effect for Feature Cards
VanillaTilt.init(document.querySelectorAll(".feature-card"), {
    max: 25,
    speed: 400,
    glare: true,
    "max-glare": 0.5,
});

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// Modal functionality for login, register, and admin buttons
const createModal = (title) => {
    const modal = document.createElement('div');
    modal.style.position = 'fixed';
    modal.style.left = '0';
    modal.style.top = '0';
    modal.style.width = '100%';
    modal.style.height = '100%';
    modal.style.backgroundColor = 'rgba(5, 5, 21, 0.8)';
    modal.style.display = 'flex';
    modal.style.justifyContent = 'center';
    modal.style.alignItems = 'center';
    modal.style.zIndex = '1001';

    const content = document.createElement('div');
    content.style.backgroundColor = 'rgba(255, 255, 255, 0.1)';
    content.style.backdropFilter = 'blur(10px)';
    content.style.padding = '40px';
    content.style.borderRadius = '20px';
    content.style.color = '#ffffff';
    content.style.textAlign = 'center';
    content.innerHTML = `
        <h2 style="color: var(--primary-color); margin-bottom: 20px;">${title}</h2>
        <p>Welcome to the ${title.toLowerCase()} interface of DMS .</p>
        <p>This feature is currently in development. Stay tuned for our groundbreaking ${title.toLowerCase()} experience!</p>
        <button id="closeModal" style="
            background: linear-gradient(45deg, var(--secondary-color), var(--tertiary-color));
            color: var(--bg-color);
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            margin-top: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        ">Close</button>
    `;

    modal.appendChild(content);
    document.body.appendChild(modal);

    document.getElementById('closeModal').onclick = () => {
        document.body.removeChild(modal);
    };
};

document.getElementById('loginBtn').onclick = () => createModal('Login');
document.getElementById('registerBtn').onclick = () => createModal('Register');
document.getElementById('adminBtn').onclick = () => createModal('Admin Panel');

// Intersection Observer for fade-in animations
const fadeInElements = document.querySelectorAll('.feature-card, .about-content');
const fadeInOptions = {
    threshold: 0.5,
    rootMargin: "0px 0px -100px 0px"
};

const fadeInOnScroll = new IntersectionObserver(function(entries, fadeInOnScroll) {
    entries.forEach(entry => {
        if (!entry.isIntersecting) {
            return;
        } else {
            entry.target.classList.add('fade-in');
            fadeInOnScroll.unobserve(entry.target);
        }
    });
}, fadeInOptions);

fadeInElements.forEach(element => {
    fadeInOnScroll.observe(element);
});

// Dynamic year update
document.querySelector('footer p').innerHTML = `&copy; ${new Date().getFullYear()} DMS. Empowering the Future of Global Giving.`;

// Hover effect for CTA button
const ctaButton = document.querySelector('.cta-button');
ctaButton.addEventListener('mousemove', (e) => {
    const rect = ctaButton.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    
    ctaButton.style.setProperty('--x', `${x}px`);
    ctaButton.style.setProperty('--y', `${y}px`);
});

;
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>
</body>
</html>