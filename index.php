<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>JANALISU - Empowering Girls Through Education and Sports</title>
  <meta name="description" content="Janalisu is a Kenyan initiative that empowers girls through quality education, sports programs, and community engagement. Join our mission to uplift lives.">
  <meta name="robots" content="index, follow">
  <meta name="author" content="Janalisu Organization">

  <!-- Open Graph for better sharing on Facebook, WhatsApp -->
  <meta property="og:title" content="JANALISU - Empowering Girls Through Education and Sports">
  <meta property="og:description" content="Janalisu supports Kenyan girls through education and sports. Discover how you can get involved.">
  <meta property="og:image" content="https://janalisu.co.ke/images/social-banner.jpg"> <!-- Replace with your actual image -->
  <meta property="og:url" content="https://janalisu.co.ke">
  <meta property="og:type" content="website">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JANALISU - Empowering Girls Through Education and Sports">
  <meta name="twitter:description" content="Support Janalisu’s mission to uplift Kenyan girls through education and sports.">
  <meta name="twitter:image" content="https://janalisu.co.ke/images/social-banner.jpg">

  <!-- Favicon (optional but recommended) -->
  <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }

        /* Header and Navigation */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            z-index: 1000;
            padding: 0.5rem 0;
            box-shadow: 0 4px 30px rgba(236, 72, 153, 0.1);
            transition: all 0.3s ease;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .logo-container {
    display: flex;
    align-items: center;
    gap: 1rem; /* Increased gap to match larger logo */
}

.logo-image {
    width: 80px; /* Increased from 50px */
    height: 80px; /* Increased from 50px */
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid transparent; /* Increased border thickness */
    background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, #ec4899 0%, #8b5cf6 50%, #06b6d4 100%) border-box;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.logo-image:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2); /* Enhanced shadow for larger logo */
}

.logo-text {
    font-size: 1.5rem; /* Increased from 1.2rem */
    font-weight: bold;
    background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 50%, #06b6d4 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0;
}

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }

        .nav-menu a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-menu a:hover {
            color: #ec4899;
            transform: translateY(-2px);
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .nav-menu a:hover::after {
            width: 100%;
        }

        .mobile-menu {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .bar {
            width: 22px;
            height: 2px;
            background: #ec4899;
            margin: 2px 0;
            transition: 0.3s;
            border-radius: 2px;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            min-height: 600px;
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.9) 0%, rgba(139, 92, 246, 0.8) 50%, rgba(6, 182, 212, 0.9) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
            padding: 0 1rem;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            max-width: 900px;
            padding: 0 1rem;
            animation: fadeInUp 1s ease;
            position: relative;
            z-index: 2;
            width: 100%;
        }

        .hero h1 {
            font-size: clamp(2rem, 5vw, 4rem);
            margin-bottom: 1rem;
            font-weight: 800;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
            background: linear-gradient(45deg, #fff 0%, #f8fafc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .hero p {
            font-size: clamp(1rem, 2.5vw, 1.4rem);
            margin-bottom: 2rem;
            opacity: 0.95;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.875rem 1.75rem;
            border: none;
            border-radius: 50px;
            font-size: clamp(0.9rem, 2vw, 1.1rem);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            min-width: 140px;
            text-align: center;
        }

        .btn-primary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(15px);
        }

        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
        }

        .btn-secondary {
            background: white;
            color: #ec4899;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background: transparent;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
        }

    /* Image Gallery Section */
.gallery {
    padding: clamp(3rem, 8vw, 6rem) 1rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
}

.gallery-container {
    max-width: 1200px;
    margin: 0 auto;
    position: relative;
}

.gallery-slider {
    position: relative;
    width: 100%;
    height: 400px; /* Reduced from 600px */
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
    margin-bottom: 2rem;
}

.slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 0.8s ease-in-out;
    display: flex;
    align-items: center;
    justify-content: center;
}

.slide.active {
    opacity: 1;
}

.slide img {
    width: 85%; /* Reduced from 100% */
    height: 85%; /* Reduced from 100% */
    object-fit: contain;
    object-position: center;
    background: #f8fafc;
    border-radius: 12px; /* Added border radius */
}

/* Alternative styling for better image display */
.slide-image-container {
    position: relative;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
}

.slide-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0, 0, 0, 0.85));
    color: white;
    padding: 2rem 1.5rem; /* Slightly reduced padding */
    text-align: center;
    backdrop-filter: blur(2px);
}

.slide-overlay h3 {
    font-size: clamp(1.2rem, 3vw, 1.8rem); /* Reduced font size */
    margin-bottom: 0.5rem;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
}

.slide-overlay p {
    font-size: clamp(0.9rem, 2vw, 1rem); /* Reduced font size */
    opacity: 0.95;
    line-height: 1.4;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
}

/* Gallery Navigation */
.gallery-nav {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
}

.nav-arrow {
    background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);
    color: white;
    border: none;
    width: 45px; /* Reduced from 50px */
    height: 45px; /* Reduced from 50px */
    border-radius: 50%;
    cursor: pointer;
    font-size: 1.1rem; /* Reduced font size */
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(236, 72, 153, 0.3);
}

.nav-arrow:hover {
    transform: translateY(-3px) scale(1.1);
    box-shadow: 0 12px 35px rgba(236, 72, 153, 0.4);
}

/* Gallery Dots */
.gallery-dots {
    display: flex;
    gap: 0.4rem; /* Slightly reduced gap */
}

.dot {
    width: 10px; /* Reduced from 12px */
    height: 10px; /* Reduced from 12px */
    border-radius: 50%;
    background: rgba(236, 72, 153, 0.3);
    cursor: pointer;
    transition: all 0.3s ease;
}

.dot.active {
    background: #ec4899;
    transform: scale(1.2);
}

.dot:hover {
    background: #ec4899;
    transform: scale(1.1);
}

/* Gallery Thumbnails */
.gallery-thumbnails {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); /* Reduced from 150px */
    gap: 0.8rem; /* Reduced gap */
    max-width: 700px; /* Reduced from 800px */
    margin: 0 auto;
}

.thumbnail {
    width: 100%;
    height: 90px; /* Reduced from 120px */
    border-radius: 8px; /* Reduced border radius */
    object-fit: cover;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent; /* Reduced border width */
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* Reduced shadow */
}

.thumbnail:hover {
    transform: translateY(-3px) scale(1.03); /* Reduced scale */
    border-color: #ec4899;
    box-shadow: 0 8px 20px rgba(236, 72, 153, 0.3); /* Reduced shadow */
}

.thumbnail.active {
    border-color: #ec4899;
    transform: scale(1.03); /* Reduced scale */
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .gallery-slider {
        height: 300px; /* Reduced from 400px */
    }
    
    .slide img {
        width: 90%; /* Slightly larger on mobile for better visibility */
        height: 90%;
    }
    
    .slide-overlay {
        padding: 1.2rem 1rem; /* Reduced padding */
    }
    
    .gallery-thumbnails {
        grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); /* Smaller thumbnails on mobile */
    }
    
    .thumbnail {
        height: 75px; /* Smaller thumbnail height on mobile */
    }
}

@media (max-width: 480px) {
    .gallery-slider {
        height: 250px; /* Further reduced for small screens */
    }
    
    .slide img {
        width: 95%;
        height: 95%;
    }
    
    .thumbnail {
        height: 65px; /* Even smaller thumbnails */
    }
}

        /* About Section */
        .about {
            padding: clamp(3rem, 8vw, 6rem) 1rem;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .section-title {
            text-align: center;
            font-size: clamp(2rem, 5vw, 3rem);
            margin-bottom: clamp(2rem, 5vw, 3rem);
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 50%, #06b6d4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
            line-height: 1.2;
        }

        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: clamp(2rem, 5vw, 4rem);
            align-items: center;
        }

        .about-text {
            font-size: clamp(1rem, 2.2vw, 1.1rem);
            line-height: 1.8;
            color: #475569;
        }

        .about-text p {
            margin-bottom: 1.5rem;
        }

        .highlight {
            color: #ec4899;
            font-weight: 700;
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Vision, Mission, Founders */
        .vision-mission {
            padding: clamp(3rem, 8vw, 6rem) 1rem;
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 50%, #06b6d4 100%);
            color: white;
            position: relative;
        }

        .vision-mission::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="80" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="20" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="20" cy="80" r="1" fill="rgba(255,255,255,0.1)"/></svg>');
            opacity: 0.3;
        }

        .vision-mission .container {
            position: relative;
            z-index: 2;
        }

        .vision-mission .section-title {
            color: white !important;
            background: white;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .vm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: clamp(1.5rem, 4vw, 3rem);
            margin-top: 2rem;
        }

        .vm-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            padding: clamp(1.5rem, 4vw, 2.5rem);
            border-radius: 20px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s ease;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }

        .vm-card:hover {
            transform: translateY(-10px) scale(1.02);
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        }

        .vm-card h3 {
            font-size: clamp(1.2rem, 3vw, 1.8rem);
            margin-bottom: 1rem;
            color: #fff;
            font-weight: 700;
        }

        .vm-card p {
            font-size: clamp(0.9rem, 2.2vw, 1.1rem);
            line-height: 1.7;
            opacity: 0.95;
        }

        /* Objectives Section */
        .objectives {
            padding: clamp(3rem, 8vw, 6rem) 1rem;
            background: white;
        }

        .objectives-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: clamp(1.5rem, 4vw, 2.5rem);
            margin-top: clamp(2rem, 5vw, 4rem);
        }

        .objective-card {
            background: linear-gradient(135deg, #fdf2f8 0%, #f3e8ff 100%);
            padding: clamp(1.5rem, 4vw, 2.5rem);
            border-radius: 20px;
            border-left: 4px solid #ec4899;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(236, 72, 153, 0.1);
            position: relative;
            overflow: hidden;
        }

        .objective-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: clamp(60px, 15vw, 100px);
            height: clamp(60px, 15vw, 100px);
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
            border-radius: 50%;
            transform: translate(50%, -50%);
        }

        .objective-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(236, 72, 153, 0.2);
            border-left-color: #8b5cf6;
        }

        .objective-card h4 {
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            font-size: clamp(1.1rem, 2.5vw, 1.4rem);
            font-weight: 700;
            position: relative;
            z-index: 2;
        }

        .objective-card p {
            color: #475569;
            line-height: 1.7;
            position: relative;
            z-index: 2;
            font-size: clamp(0.9rem, 2vw, 1rem);
        }

        /* Stats Section */
        .stats {
            padding: clamp(3rem, 8vw, 6rem) 1rem;
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.05) 0%, rgba(139, 92, 246, 0.05) 50%, rgba(6, 182, 212, 0.05) 100%);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: clamp(1.5rem, 4vw, 2.5rem);
            margin-top: 2rem;
        }

        .stat-card {
            text-align: center;
            padding: clamp(2rem, 5vw, 3rem) 1rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 50%, #06b6d4 100%);
        }

        .stat-card:hover {
            transform: translateY(-8px) scale(1.03);
            border-color: #ec4899;
            box-shadow: 0 20px 50px rgba(236, 72, 153, 0.2);
        }

        .stat-number {
            font-size: clamp(2rem, 8vw, 3.5rem);
            font-weight: 900;
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 50%, #06b6d4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            line-height: 1;
        }

        .stat-label {
            font-size: clamp(1rem, 2.5vw, 1.2rem);
            color: #475569;
            font-weight: 600;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            padding: clamp(2rem, 5vw, 4rem) 1rem 1rem;
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 50%, #06b6d4 100%);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: clamp(1.5rem, 4vw, 3rem);
        }

        .footer-section h3 {
            background: linear-gradient(135deg, #ec4899 0%, #06b6d4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            font-size: clamp(1.1rem, 2.5vw, 1.4rem);
            font-weight: 700;
        }

        .footer-section p, .footer-section a {
            color: #cbd5e1;
            text-decoration: none;
            margin-bottom: 0.6rem;
            display: block;
            transition: color 0.3s ease;
            font-size: clamp(0.9rem, 2vw, 1rem);
        }

        .footer-section a:hover {
            color: #ec4899;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #475569;
            color: #94a3b8;
            font-size: clamp(0.8rem, 2vw, 0.9rem);
        }

        /* Animations */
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

        .fade-in {
            animation: fadeInUp 0.8s ease;
        }

        /* Floating animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .float-animation {
            animation: float 3s ease-in-out infinite;
        }

        /* Responsive Breakpoints */
        @media (max-width: 575px) {
            .nav-menu {
                position: fixed;
                left: -100%;
                top: 60px;
                flex-direction: column;
                background-color: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(20px);
                width: 100%;
                text-align: center;
                transition: 0.3s;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
                padding: 1.5rem 0;
                gap: 1rem;
            }

            .nav-menu.active {
                left: 0;
            }

            .mobile-menu {
                display: flex;
            }

            .hero {
                min-height: 500px;
                padding-top: 80px;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
                gap: 0.75rem;
            }

            .btn {
                width: 80%;
                max-width: 250px;
            }

            .gallery-slider {
                height: 300px;
            }

            .gallery-nav {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-arrow {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .gallery-thumbnails {
                grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            }

            .thumbnail {
                height: 80px;
            }
        }

        @media (min-width: 576px) and (max-width: 767px) {
            .nav-menu {
                position: fixed;
                left: -100%;
                top: 65px;
                flex-direction: column;
                background-color: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(20px);
                width: 100%;
                text-align: center;
                transition: 0.3s;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
                padding: 2rem 0;
            }

            .nav-menu.active {
                left: 0;
            }

            .mobile-menu {
                display: flex;
            }

            .gallery-slider {
                height: 400px;
            }

            .gallery-thumbnails {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            }
        }

        @media (min-width: 768px) and (max-width: 991px) {
            .gallery-thumbnails {
                grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav>
            <div class="logo-container">
                <img src="janalisu.jpg" alt="Janalisu Logo" class="logo-image">
                <div class="logo-text">JANALISU EMPOWERMENT GROUP</div>
            </div>

            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="events.php">Events</a></li>
                <li><a href="donate.php">Donate</a></li>
                 <li><a href="login.php">Login</a></li>
            </ul>
            <div class="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </nav>
    </header>
<br><br>
    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1 class="float-animation">Empowering Girls Through Education & Sports</h1>
            <p>Breaking barriers in Wang'chieng Ward, Homa Bay County. We use football and mentorship to keep girls in school and build resilient communities.</p>
            <div class="cta-buttons">
                <a href="donate.php" class="btn btn-primary">Support Our Mission</a>
               
            </div>
        </div>
    </section>
<br><br>
    <!-- Image Gallery Section -->
    <section id="gallery" class="gallery">
        <div class="gallery-container">
            <h2 class="section-title">Our Journey in Pictures</h2>
            
            <!-- Main Gallery Slider -->
            <div class="gallery-slider">
                <div class="slide active">
                   <img src="image1.jpg" alt="Girls playing football">
                    <div class="slide-overlay">
                        <h3>Empowering Through Sports</h3>
                        <p>Building confidence and skills through football training sessions</p>
                    </div>
                </div>
                <div class="slide">
                    <img src="image4.jpg" alt="Educational programs">
                    <div class="slide-overlay">
                        <h3>Educational Excellence</h3>
                        <p>Supporting girls to achieve their academic dreams and potential</p>
                    </div>
                </div>
                <div class="slide">
                    <img src="image2.jpg" alt="Community mentorship">
                    <div class="slide-overlay">
                        <h3>Community Support</h3>
                        <p>Building strong networks of mentorship and guidance</p>
                    </div>
                </div>
                <div class="slide">
                    <img src="image3.jpg" alt="Leadership development">
                    <div class="slide-overlay">
                        <h3>Leadership Training</h3>
                        <p>Developing the next generation of female leaders</p>
                    </div>
                </div>
                <div class="slide">
                    <img src="janalisu.jpg" alt="Scholarship programs">
                    <div class="slide-overlay">
                        <h3>Educational Support</h3>
                        <p>Providing scholarships and resources for continued learning</p>
                    </div>
                </div>
            </div>

            <!-- Gallery Navigation -->
            <div class="gallery-nav">
                <button class="nav-arrow" id="prevBtn">‹</button>
                <div class="gallery-dots">
                    <span class="dot active" data-slide="0"></span>
                    <span class="dot" data-slide="1"></span>
                    <span class="dot" data-slide="2"></span>
                    <span class="dot" data-slide="3"></span>
                    <span class="dot" data-slide="4"></span>
                </div>
                <button class="nav-arrow" id="nextBtn">›</button>
            </div>

            <!-- Gallery Thumbnails -->
            <div class="gallery-thumbnails">
                <img src="image1.jpg" alt="Football training" class="thumbnail active" data-slide="0">
                <img src="image2.jpg" alt="Educational Programmes" class="thumbnail" data-slide="1">
                <img src="image3.jpg" alt="Mentorship" class="thumbnail" data-slide="2">
                <img src="image7.jpg" alt="Leadership" class="thumbnail" data-slide="3">
                <img src="janalisu.jpg" alt="Scholarships" class="thumbnail" data-slide="4">
            </div>
        </div>
    </section>
<br><br>
    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <h2 class="section-title">About JANALISU</h2>
            <div class="about-grid">
                <div class="about-text">
                    <p>The <span class="highlight">Janalisu Empowerment Group</span> is a beacon of hope in Wang'chieng Ward, Homa Bay County, Kenya. Founded on the belief that every girl deserves the opportunity to reach her full potential, we combine the power of sports, education, and community support to create lasting change.</p>
                    
                    <p>Our unique approach uses <span class="highlight">football as a vehicle for empowerment</span>, bringing girls together in a safe, supportive environment where they can build confidence, develop leadership skills, and form lifelong friendships. Through our comprehensive programs, we address the multiple barriers that prevent girls from completing their education.</p>
                    
                    <p>Since our inception, we have directly impacted over <span class="highlight">200 girls</span> in our community, providing not just sports training, but mentorship, educational support, and life skills development that prepare them for successful futures.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision, Mission, and Founders -->
    <section class="vision-mission">
        <div class="container">
            <h2 class="section-title">Our Foundation</h2>
            <div class="vm-grid">
                <div class="vm-card">
                    <h3>Our Vision</h3>
                    <p>A community where every girl has equal access to education, sports, and opportunities to become a confident leader who contributes positively to society.</p>
                </div>
                <div class="vm-card">
                    <h3>Our Mission</h3>
                    <p>To empower girls in Wang'chieng Ward through football, education, and mentorship programs that build confidence, develop life skills, and ensure school retention.</p>
                </div>
                <div class="vm-card">
                    <h3>Our Founders</h3>
                    <p>Led by passionate community advocates who understand the challenges facing girls in rural Kenya and are committed to creating sustainable solutions through sports and education.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Objectives Section -->
    <section class="objectives">
        <div class="container">
            <h2 class="section-title">Our Core Objectives</h2>
            <div class="objectives-grid">
                <div class="objective-card">
                    <h4>Education First</h4>
                    <p>Ensure girls complete their primary and secondary education by providing academic support, scholarships, and removing barriers to school attendance.</p>
                </div>
                <div class="objective-card">
                    <h4>Sports Excellence</h4>
                    <p>Use football as a tool for physical fitness, teamwork, discipline, and confidence building while discovering and nurturing sporting talent.</p>
                </div>
                <div class="objective-card">
                    <h4>Life Skills Development</h4>
                    <p>Provide comprehensive mentorship covering leadership, communication, financial literacy, and personal development skills.</p>
                </div>
                <div class="objective-card">
                    <h4>Community Integration</h4>
                    <p>Engage families and community leaders to create supportive environments that value girls' education and participation in sports.</p>
                </div>
                <div class="objective-card">
                    <h4>Economic Empowerment</h4>
                    <p>Introduce vocational training and entrepreneurship skills to ensure girls have multiple pathways to economic independence.</p>
                </div>
                <div class="objective-card">
                    <h4>Health & Wellness</h4>
                    <p>Promote physical and mental health through sports, nutrition education, and access to healthcare resources and information.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <h2 class="section-title">Our Impact in Numbers</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">200+</div>
                    <div class="stat-label">Girls Empowered</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">95%</div>
                    <div class="stat-label">School Retention Rate</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">15</div>
                    <div class="stat-label">Community Programs</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Scholarships Awarded</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p>Wang'chieng Ward</p>
                <p>Homa Bay County, Kenya</p>
                <p>Phone: +254 723 695 920 / +254 727 479 052 / +254 712 551 917</p>
                <p>Email: info@janalisu.org</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="#home">Home</a>
                <a href="#about">About Us</a>
                <a href="#gallery">Gallery</a>
                <a href="events.php">Events</a>
                <a href="donate.php">Donate</a>
            </div>
           
            <div class="footer-section">
                <h3>Get Involved</h3>
                <a href="donate.php">Make a Donation</a>
                <a href="about.php">Volunteer</a>
                <a href="donate.php">Sponsor a Girl</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Janalisu Empowerment Group. All rights reserved. | Empowering girls, transforming communities.</p>
            <p>metatechsolutions.com</p>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        const mobileMenu = document.querySelector('.mobile-menu');
        const navMenu = document.querySelector('.nav-menu');

        mobileMenu.addEventListener('click', () => {
            mobileMenu.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('.nav-menu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });

        // Gallery Slider Functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');
        const thumbnails = document.querySelectorAll('.thumbnail');
        const totalSlides = slides.length;

        function showSlide(n) {
            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');
            thumbnails[currentSlide].classList.remove('active');
            
            currentSlide = (n + totalSlides) % totalSlides;
            
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
            thumbnails[currentSlide].classList.add('active');
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        // Event listeners for navigation
        document.getElementById('nextBtn').addEventListener('click', nextSlide);
        document.getElementById('prevBtn').addEventListener('click', prevSlide);

        // Dot navigation
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => showSlide(index));
        });

        // Thumbnail navigation
        thumbnails.forEach((thumbnail, index) => {
            thumbnail.addEventListener('click', () => showSlide(index));
        });

        // Auto-advance slides
        setInterval(nextSlide, 5000);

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

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(255, 255, 255, 0.98)';
                header.style.boxShadow = '0 4px 30px rgba(236, 72, 153, 0.15)';
            } else {
                header.style.background = 'rgba(255, 255, 255, 0.95)';
                header.style.boxShadow = '0 4px 30px rgba(236, 72, 153, 0.1)';
            }
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, observerOptions);

        // Observe sections for animations
        document.querySelectorAll('section').forEach(section => {
            observer.observe(section);
        });

        // Counter animation for stats
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            const speed = 200;

            counters.forEach(counter => {
                const updateCount = () => {
                    const target = parseInt(counter.innerText.replace(/\D/g, ''));
                    const count = parseInt(counter.getAttribute('data-count') || 0);
                    const increment = target / speed;

                    if (count < target) {
                        counter.setAttribute('data-count', Math.ceil(count + increment));
                        const suffix = counter.innerText.replace(/\d/g, '');
                        counter.innerText = Math.ceil(count + increment) + suffix;
                        setTimeout(updateCount, 1);
                    } else {
                        const suffix = counter.innerText.replace(/\d/g, '');
                        counter.innerText = target + suffix;
                    }
                };
                updateCount();
            });
        }
function animateCounters() {
    const counters = document.querySelectorAll('.stat-number');
    counters.forEach(counter => {
      const originalText = counter.textContent.trim();
      const hasPlus = originalText.includes('+');
      const hasPercent = originalText.includes('%');
      const target = parseInt(originalText.replace(/\D/g, '')); // Remove non-digits

      let count = 0;
      const increment = target / 100; // Speed control

      const updateCounter = () => {
        count += increment;
        if (count < target) {
          counter.textContent = Math.ceil(count) + (hasPercent ? '%' : hasPlus ? '+' : '');
          requestAnimationFrame(updateCounter);
        } else {
          counter.textContent = target + (hasPercent ? '%' : hasPlus ? '+' : '');
        }
      };

      updateCounter();
    });
  }

  // Trigger counter animation when stats section is visible
  const statsSection = document.querySelector('.stats');
  const statsObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounters();
        statsObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  if (statsSection) {
    statsObserver.observe(statsSection);
  }
    </script>
</body>
</html>