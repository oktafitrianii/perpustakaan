
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#071d46">
    <title>Perpustakaan Digital Universitas Prabumulih</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --navy: #071d46;
            --navy-2: #102e64;
            --navy-3: #174b91;
            --blue: #2864ad;
            --blue-light: #eaf2ff;
            --gold: #e6b653;
            --gold-light: #f6dfa2;
            --white: #ffffff;
            --text: #233653;
            --muted: #71809a;
            --surface: #f4f7fc;
            --border: #e3eaf4;
            --shadow: 0 15px 40px rgba(7, 29, 70, .10);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: var(--white);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input {
            font: inherit;
        }

        .container {
            width: min(1180px, calc(100% - 48px));
            margin: auto;
        }

        .section {
            padding: 95px 0;
        }

        .section-heading {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 48px;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--blue);
            background: var(--blue-light);
            padding: 9px 17px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 4vw, 43px);
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 15px;
            line-height: 1.8;
        }

        /* NAVBAR */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(5, 24, 59, .96);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255,255,255,.10);
            transition: .3s ease;
        }

        .navbar.scrolled {
            background: rgba(5, 24, 59, .99);
            box-shadow: 0 8px 25px rgba(0,0,0,.18);
        }

        .nav-container {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--gold), #f8dfa0);
            color: var(--navy);
            border-radius: 13px;
            font-size: 21px;
        }

        .brand-text strong {
            display: block;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .2px;
        }

        .brand-text span {
            display: block;
            font-size: 10px;
            color: #d8e4f6;
            margin-top: 3px;
            letter-spacing: .7px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 29px;
        }

        .nav-menu a {
            color: #e7eefb;
            font-size: 13px;
            font-weight: 600;
            transition: .25s;
            position: relative;
        }

        .nav-menu a:not(.nav-login)::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -9px;
            height: 2px;
            width: 0;
            background: var(--gold);
            transition: .25s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: var(--gold-light);
        }

        .nav-menu a:hover::after,
        .nav-menu a.active::after {
            width: 100%;
        }

        .nav-menu .nav-login {
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            color: var(--navy);
            padding: 11px 21px;
            border-radius: 9px;
            font-weight: 800;
        }

        .nav-menu .nav-login:hover {
            color: var(--navy);
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(230,182,83,.25);
        }

        .menu-toggle {
            display: none;
            width: 43px;
            height: 43px;
            border: 1px solid rgba(255,255,255,.2);
            background: rgba(255,255,255,.08);
            color: white;
            border-radius: 10px;
            font-size: 19px;
            cursor: pointer;
        }

        /* HERO */
        .hero {
            min-height: 690px;
            padding: 155px 0 95px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(100deg, rgba(4,20,51,.96) 0%, rgba(8,34,78,.88) 48%, rgba(8,34,78,.54) 100%),
                url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg') center/cover no-repeat;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            right: -150px;
            top: 80px;
            border: 1px solid rgba(230,182,83,.2);
            border-radius: 50%;
            box-shadow: 0 0 0 45px rgba(230,182,83,.035),
                        0 0 0 90px rgba(230,182,83,.025);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 740px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 17px;
            border: 1px solid rgba(230,182,83,.45);
            border-radius: 30px;
            color: var(--gold-light);
            background: rgba(230,182,83,.10);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 25px;
        }

        .hero h1 {
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: clamp(39px, 6vw, 65px);
            line-height: 1.14;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: var(--gold);
        }

        .hero-description {
            color: #dbe6f6;
            font-size: 16px;
            line-height: 1.9;
            max-width: 640px;
            margin-bottom: 32px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
            margin-bottom: 37px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border-radius: 10px;
            padding: 14px 23px;
            font-size: 13px;
            font-weight: 800;
            transition: .25s;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .btn-gold {
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            color: var(--navy);
            box-shadow: 0 9px 24px rgba(230,182,83,.18);
        }

        .btn-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 13px 28px rgba(230,182,83,.28);
        }

        .btn-outline {
            color: white;
            border-color: rgba(255,255,255,.55);
            background: rgba(255,255,255,.07);
        }

        .btn-outline:hover {
            background: white;
            color: var(--navy);
        }

        .hero-search {
            display: flex;
            align-items: center;
            max-width: 580px;
            padding: 7px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 12px 35px rgba(0,0,0,.17);
        }

        .hero-search i {
            color: var(--blue);
            padding: 0 13px;
        }

        .hero-search input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            color: var(--navy);
            padding: 12px 4px;
            font-size: 13px;
        }

        .hero-search button {
            border: none;
            border-radius: 8px;
            background: var(--navy);
            color: white;
            padding: 12px 20px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .hero-search button:hover {
            background: var(--blue);
        }

        /* KEUNGGULAN */
        .benefits {
            background: white;
            padding: 28px 0;
            position: relative;
            z-index: 3;
            box-shadow: 0 8px 30px rgba(7,29,70,.06);
        }

        .benefit-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 10px 20px;
            border-right: 1px solid var(--border);
        }

        .benefit-item:last-child {
            border-right: none;
        }

        .benefit-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: var(--blue-light);
            color: var(--blue);
            border-radius: 13px;
            font-size: 19px;
        }

        .benefit-item h4 {
            color: var(--navy);
            font-size: 14px;
            margin-bottom: 4px;
        }

        .benefit-item p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* TENTANG */
        .about {
            background: var(--surface);
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 65px;
        }

        .about-image {
            position: relative;
            padding: 0 20px 20px 0;
        }

        .about-image img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: var(--shadow);
            display: block;
        }

        .about-image::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: 0;
            width: 65%;
            height: 65%;
            border-right: 5px solid var(--gold);
            border-bottom: 5px solid var(--gold);
            border-radius: 0 0 18px 0;
            z-index: -1;
        }

        .about-content .section-label {
            margin-bottom: 18px;
        }

        .about-content h2 {
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 4vw, 42px);
            line-height: 1.25;
            margin-bottom: 20px;
        }

        .about-content p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 15px;
        }

        .about-points {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 13px;
            margin: 25px 0 28px;
        }

        .about-point {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
        }

        .about-point i {
            color: #c9952e;
        }

        /* AKSES CEPAT */
        .quick-access {
            padding: 55px 0;
            background: white;
        }

        .quick-card {
            background: linear-gradient(115deg, var(--navy), var(--navy-2));
            border-radius: 20px;
            padding: 36px 42px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            position: relative;
            overflow: hidden;
        }

        .quick-card::after {
            content: '';
            position: absolute;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(230,182,83,.22);
            border-radius: 50%;
            right: 16%;
            top: -160px;
            box-shadow: 0 0 0 30px rgba(230,182,83,.035),
                        0 0 0 60px rgba(230,182,83,.025);
        }

        .quick-card h3 {
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .quick-card p {
            color: #cbd8ec;
            font-size: 13px;
            line-height: 1.7;
            position: relative;
            z-index: 1;
        }

        .quick-card .btn {
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }

        /* LAYANAN */
        .services {
            background: var(--surface);
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .service-card {
            min-height: 260px;
            position: relative;
            overflow: hidden;
            padding: 31px 27px;
            border-radius: 17px;
            color: white;
            background: linear-gradient(145deg, #071d46, #143c78);
            box-shadow: 0 12px 28px rgba(7,29,70,.12);
            transition: .3s ease;
        }

        .service-card::before {
            content: '';
            position: absolute;
            width: 160px;
            height: 160px;
            border: 1px solid rgba(230,182,83,.16);
            border-radius: 50%;
            right: -60px;
            top: -65px;
            box-shadow: 0 0 0 22px rgba(230,182,83,.035);
        }

        .service-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 18px 35px rgba(7,29,70,.20);
        }

        .service-icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            background: rgba(230,182,83,.15);
            border: 1px solid rgba(230,182,83,.38);
            color: var(--gold);
            border-radius: 15px;
            font-size: 22px;
            margin-bottom: 24px;
        }

        .service-card h3 {
            color: white;
            font-size: 18px;
            margin-bottom: 12px;
        }

        .service-card p {
            color: #cbd8ec;
            font-size: 13px;
            line-height: 1.8;
        }

        /* KOLEKSI */
        .collection {
            background: white;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .book-card {
            border: 1px solid var(--border);
            border-radius: 15px;
            overflow: hidden;
            background: white;
            transition: .3s;
        }

        .book-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow);
        }

        .book-cover {
            height: 225px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #102e64, #2864ad);
        }

        .book-cover::before {
            content: '';
            position: absolute;
            width: 170px;
            height: 170px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
        }

        .book-cover::after {
            content: '';
            position: absolute;
            width: 120px;
            height: 120px;
            border: 1px solid rgba(230,182,83,.35);
            border-radius: 50%;
        }

        .book-cover i {
            position: relative;
            z-index: 1;
            color: var(--gold-light);
            font-size: 65px;
        }

        .book-info {
            padding: 19px;
        }

        .book-category {
            color: #b08026;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .book-info h3 {
            color: var(--navy);
            font-size: 15px;
            margin: 9px 0;
            line-height: 1.5;
        }

        .book-info p {
            color: var(--muted);
            font-size: 12px;
        }

        .collection-note {
            margin-top: 30px;
            padding: 17px 20px;
            background: var(--blue-light);
            border-radius: 12px;
            color: var(--navy-2);
            font-size: 12px;
            line-height: 1.7;
            text-align: center;
        }

        /* QUOTE */
        .quote-section {
            padding: 75px 0;
            background: linear-gradient(120deg, #071d46, #174b91);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .quote-section::before,
        .quote-section::after {
            content: '“';
            position: absolute;
            color: rgba(230,182,83,.10);
            font-family: Georgia, serif;
            font-size: 250px;
            line-height: 1;
        }

        .quote-section::before {
            top: -45px;
            left: 7%;
        }

        .quote-section::after {
            content: '”';
            right: 7%;
            bottom: -130px;
        }

        .quote-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: auto;
        }

        .quote-content i {
            color: var(--gold);
            font-size: 28px;
            margin-bottom: 20px;
        }

        .quote-content h2 {
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: clamp(23px, 3.5vw, 34px);
            line-height: 1.55;
            margin-bottom: 18px;
        }

        .quote-content p {
            color: var(--gold-light);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* KONTAK */
        .contact {
            position: relative;
            overflow: hidden;
            padding: 95px 0;
            background:
                radial-gradient(circle at 5% 15%, rgba(40,100,173,.30), transparent 30%),
                radial-gradient(circle at 95% 90%, rgba(230,182,83,.12), transparent 28%),
                linear-gradient(135deg, #061735 0%, #0b2857 55%, #102e64 100%);
        }

        .contact::before,
        .contact::after {
            content: '';
            position: absolute;
            border: 1px solid rgba(230,182,83,.13);
            border-radius: 50%;
            pointer-events: none;
        }

        .contact::before {
            width: 420px;
            height: 420px;
            top: -230px;
            right: -100px;
            box-shadow: 0 0 0 35px rgba(230,182,83,.025),
                        0 0 0 70px rgba(230,182,83,.02);
        }

        .contact::after {
            width: 300px;
            height: 300px;
            bottom: -200px;
            left: -100px;
        }

        .contact-layout {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: .85fr 1.15fr;
            gap: 55px;
            align-items: center;
        }

        .contact-intro .section-label {
            color: var(--gold-light);
            background: rgba(230,182,83,.12);
            border: 1px solid rgba(230,182,83,.25);
        }

        .contact-intro h2 {
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 45px);
            line-height: 1.2;
            margin-bottom: 19px;
        }

        .contact-intro h2 span {
            color: var(--gold);
        }

        .contact-intro p {
            color: #cbd8ec;
            font-size: 14px;
            line-height: 1.9;
            max-width: 430px;
        }

        .contact-decoration {
            margin-top: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--gold-light);
            font-size: 12px;
            font-weight: 700;
        }

        .contact-decoration span {
            width: 42px;
            height: 2px;
            background: var(--gold);
        }

        .contact-cards {
            display: grid;
            gap: 14px;
        }

        .contact-card {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 21px 23px;
            border-radius: 14px;
            background: rgba(255,255,255,.075);
            border: 1px solid rgba(255,255,255,.13);
            backdrop-filter: blur(10px);
            transition: .25s;
        }

        .contact-card:hover {
            background: rgba(255,255,255,.12);
            border-color: rgba(230,182,83,.5);
            transform: translateX(5px);
        }

        .contact-icon {
            width: 51px;
            height: 51px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            color: var(--navy);
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            border-radius: 13px;
            font-size: 19px;
        }

        .contact-card h3 {
            color: var(--gold-light);
            font-size: 12px;
            letter-spacing: .5px;
            margin-bottom: 6px;
        }

        .contact-card p,
        .contact-card a {
            color: white;
            font-size: 13px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .contact-card a:hover {
            color: var(--gold-light);
        }

        .contact-cta {
            position: relative;
            z-index: 1;
            margin-top: 35px;
            text-align: center;
        }

        .contact-cta p {
            color: #d4e0f1;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .contact-cta .btn {
            min-width: 210px;
        }

        /* FOOTER */
        .footer {
            background: #04132e;
            padding: 55px 0 22px;
            color: white;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 50px;
            padding-bottom: 38px;
        }

        .footer-about p {
            max-width: 370px;
            color: #aebed5;
            font-size: 12px;
            line-height: 1.9;
            margin-top: 18px;
        }

        .footer h3 {
            font-size: 14px;
            color: var(--gold-light);
            margin-bottom: 19px;
        }

        .footer-links {
            display: grid;
            gap: 12px;
        }

        .footer-links a {
            width: fit-content;
            color: #b9c7dc;
            font-size: 12px;
            transition: .2s;
        }

        .footer-links a:hover {
            color: var(--gold);
            transform: translateX(4px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.12);
            padding-top: 21px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            color: #91a3bd;
            font-size: 11px;
        }

        .footer-bottom span {
            color: var(--gold);
        }

        /* RESPONSIVE */
        @media (max-width: 1050px) {
            .nav-menu {
                gap: 18px;
            }

            .nav-menu a {
                font-size: 12px;
            }

            .about-grid {
                gap: 40px;
            }

            .book-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .contact-layout {
                gap: 35px;
            }
        }

        @media (max-width: 800px) {
            html {
                scroll-padding-top: 78px;
            }

            .container {
                width: min(100% - 36px, 650px);
            }

            .nav-container {
                min-height: 72px;
            }

            .menu-toggle {
                display: grid;
                place-items: center;
            }

            .nav-menu {
                position: absolute;
                top: 72px;
                left: 0;
                width: 100%;
                display: none;
                flex-direction: column;
                align-items: stretch;
                gap: 0;
                padding: 12px 20px 20px;
                background: #071d46;
                border-top: 1px solid rgba(255,255,255,.10);
                box-shadow: 0 15px 25px rgba(0,0,0,.20);
            }

            .nav-menu.show {
                display: flex;
            }

            .nav-menu a {
                padding: 14px 9px;
                border-bottom: 1px solid rgba(255,255,255,.08);
                font-size: 13px;
            }

            .nav-menu a::after {
                display: none;
            }

            .nav-menu .nav-login {
                text-align: center;
                margin-top: 12px;
                border: none;
            }

            .hero {
                min-height: 650px;
                padding: 125px 0 75px;
                background-position: 60% center;
            }

            .hero h1 {
                font-size: clamp(37px, 8vw, 53px);
            }

            .benefit-grid {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .benefit-item {
                border-right: none;
                border-bottom: 1px solid var(--border);
                padding: 12px 5px;
            }

            .benefit-item:last-child {
                border-bottom: none;
            }

            .section {
                padding: 70px 0;
            }

            .about-grid {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .about-image img {
                height: 330px;
            }

            .quick-card {
                padding: 30px;
                align-items: flex-start;
                flex-direction: column;
            }

            .service-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .contact-layout {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .contact-intro p {
                max-width: 600px;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
            }

            .footer-about {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 520px) {
            .container {
                width: calc(100% - 30px);
            }

            .brand-icon {
                width: 39px;
                height: 39px;
                font-size: 18px;
            }

            .brand-text strong {
                font-size: 12px;
            }

            .brand-text span {
                font-size: 9px;
            }

            .hero {
                min-height: 680px;
                padding: 120px 0 65px;
            }

            .hero-label {
                font-size: 10px;
            }

            .hero h1 {
                font-size: 37px;
            }

            .hero-description {
                font-size: 13px;
            }

            .hero-actions {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .hero-actions .btn {
                padding: 13px 10px;
                font-size: 11px;
            }

            .hero-search {
                flex-wrap: wrap;
            }

            .hero-search input {
                font-size: 12px;
            }

            .hero-search button {
                padding: 11px 13px;
                font-size: 11px;
            }

            .section {
                padding: 60px 0;
            }

            .section-heading {
                margin-bottom: 32px;
            }

            .section-heading h2,
            .about-content h2 {
                font-size: 30px;
            }

            .about-image img {
                height: 260px;
            }

            .about-points {
                grid-template-columns: 1fr;
            }

            .quick-card {
                padding: 25px 21px;
            }

            .quick-card h3 {
                font-size: 21px;
            }

            .service-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .service-card {
                min-height: auto;
                padding: 25px;
            }

            .book-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .book-cover {
                height: 155px;
            }

            .book-cover i {
                font-size: 48px;
            }

            .book-info {
                padding: 13px;
            }

            .book-info h3 {
                font-size: 12px;
            }

            .book-info p {
                font-size: 10px;
            }

            .contact {
                padding: 65px 0;
            }

            .contact-intro h2 {
                font-size: 33px;
            }

            .contact-card {
                padding: 17px 14px;
                gap: 13px;
            }

            .contact-icon {
                width: 44px;
                height: 44px;
                font-size: 16px;
            }

            .contact-card p,
            .contact-card a {
                font-size: 11px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .footer-about {
                grid-column: auto;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
                line-height: 1.7;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar" id="navbar">
        <div class="container nav-container">

            <a href="#beranda" class="brand">
                <div class="brand-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="brand-text">
                    <strong>PERPUSTAKAAN DIGITAL</strong>
                    <span>UNIVERSITAS PRABUMULIH</span>
                </div>
            </a>

            <button class="menu-toggle" id="menuToggle" aria-label="Buka menu navigasi" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>

            <nav class="nav-menu" id="navMenu">
                <a href="#beranda" class="active">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#layanan">Layanan</a>
                <a href="#koleksi">Koleksi</a>
                <a href="#kontak">Kontak</a>
                <a href="{{ route('login') }}" class="nav-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            </nav>

        </div>
    </header>

    <!-- HERO -->
    <section class="hero" id="beranda">
        <div class="container">
            <div class="hero-content">

                <div class="hero-label">
                    <i class="fas fa-graduation-cap"></i>
                    UNIVERSITAS PRABUMULIH
                </div>

                <h1>
                    Jelajahi Ilmu,<br>
                    Bangun Masa Depan<br>
                    <span>Bersama Perpustakaan.</span>
                </h1>

                <p class="hero-description">
                    Selamat datang di Perpustakaan Digital Universitas Prabumulih.
                    Temukan berbagai koleksi buku dan nikmati kemudahan layanan
                    perpustakaan dalam satu sistem informasi yang terintegrasi.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('login') }}" class="btn btn-gold">
                        Mulai Membaca <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#tentang" class="btn btn-outline">
                        <i class="fas fa-info-circle"></i> Kenali Kami
                    </a>
                </div>

                <form action="{{ url('/login') }}" method="GET" class="hero-search">
                    <i class="fas fa-search"></i>
                    <input type="text" name="cari" placeholder="Cari buku yang ingin kamu temukan...">
                    <button type="submit">Cari Buku</button>
                </form>

            </div>
        </div>
    </section>

    <!-- KEUNGGULAN -->
    <section class="benefits">
        <div class="container">
            <div class="benefit-grid">

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div>
                        <h4>Koleksi Buku</h4>
                        <p>Beragam koleksi untuk mendukung kegiatan akademik.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <div>
                        <h4>Akses Digital</h4>
                        <p>Akses layanan perpustakaan melalui sistem berbasis web.</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h4>Layanan Praktis</h4>
                        <p>Kelola peminjaman dan riwayat buku dengan lebih mudah.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- TENTANG -->
    <section class="section about" id="tentang">
        <div class="container">
            <div class="about-grid">

                <div class="about-image">
                    <img
                        src="https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg"
                        alt="Gedung Universitas Prabumulih"
                        loading="lazy">
                </div>

                <div class="about-content">
                    <div class="section-label">
                        <i class="fas fa-landmark"></i> Tentang Kami
                    </div>

                    <h2>Pusat Informasi dan Pengetahuan Kampus</h2>

                    <p>
                        Perpustakaan Digital Universitas Prabumulih merupakan
                        sistem informasi perpustakaan yang dirancang untuk
                        membantu pengelolaan koleksi buku dan layanan perpustakaan
                        secara lebih efektif.
                    </p>

                    <p>
                        Melalui sistem ini, anggota dapat melihat katalog buku,
                        mengajukan peminjaman, memantau status transaksi, serta
                        memperoleh informasi layanan perpustakaan secara online.
                    </p>

                    <div class="about-points">
                        <div class="about-point">
                            <i class="fas fa-check-circle"></i>
                            Katalog buku digital
                        </div>
                        <div class="about-point">
                            <i class="fas fa-check-circle"></i>
                            Peminjaman online
                        </div>
                        <div class="about-point">
                            <i class="fas fa-check-circle"></i>
                            Riwayat transaksi
                        </div>
                        <div class="about-point">
                            <i class="fas fa-check-circle"></i>
                            Informasi pengembalian
                        </div>
                    </div>

                    <a href="{{ route('login') }}" class="btn btn-gold">
                        Jelajahi Perpustakaan <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- AKSES CEPAT -->
    <section class="quick-access">
        <div class="container">
            <div class="quick-card">
                <div>
                    <h3>Mulai Perjalanan Literasimu</h3>
                    <p>
                        Masuk ke akun perpustakaan untuk menikmati berbagai
                        layanan digital yang tersedia.
                    </p>
                </div>

                <a href="{{ route('login') }}" class="btn btn-gold">
                    Masuk Sekarang <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- LAYANAN -->
    <section class="section services" id="layanan">
        <div class="container">

            <div class="section-heading">
                <div class="section-label">
                    <i class="fas fa-layer-group"></i> Layanan Perpustakaan
                </div>
                <h2>Kemudahan Layanan dalam Satu Sistem</h2>
                <p>
                    Nikmati berbagai fasilitas perpustakaan yang dirancang
                    untuk membantu kebutuhan informasi dan kegiatan akademik.
                </p>
            </div>

            <div class="service-grid">

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3>Katalog Buku</h3>
                    <p>
                        Telusuri koleksi buku berdasarkan judul, penulis,
                        maupun kategori untuk menemukan referensi yang dibutuhkan.
                    </p>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-hand-holding"></i>
                    </div>
                    <h3>Peminjaman Buku</h3>
                    <p>
                        Ajukan peminjaman buku melalui keranjang peminjaman
                        dan pantau status pengajuan secara praktis.
                    </p>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-undo-alt"></i>
                    </div>
                    <h3>Pengembalian Buku</h3>
                    <p>
                        Pantau informasi batas waktu pengembalian serta
                        riwayat pengembalian buku yang telah dilakukan.
                    </p>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3>Riwayat Peminjaman</h3>
                    <p>
                        Lihat informasi transaksi peminjaman sebelumnya
                        beserta status dan detail buku yang dipinjam.
                    </p>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <h3>Denda dan Pembayaran</h3>
                    <p>
                        Periksa informasi denda dan kelola pembayaran
                        sesuai ketentuan layanan perpustakaan.
                    </p>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3>Notifikasi</h3>
                    <p>
                        Dapatkan informasi dan pengingat terkait aktivitas
                        peminjaman serta pengembalian buku.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- KOLEKSI -->
    <section class="section collection" id="koleksi">
        <div class="container">

            <div class="section-heading">
                <div class="section-label">
                    <i class="fas fa-book-reader"></i> Koleksi Perpustakaan
                </div>
                <h2>Temukan Referensi Pengetahuan</h2>
                <p>
                    Beragam bidang pengetahuan dapat menjadi sumber inspirasi
                    dan referensi untuk mendukung proses belajar.
                </p>
            </div>

            <div class="book-grid">

                <div class="book-card">
                    <div class="book-cover">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <div class="book-info">
                        <span class="book-category">Teknologi</span>
                        <h3>Teknologi Informasi</h3>
                        <p>Referensi bidang teknologi dan komputer.</p>
                    </div>
                </div>

                <div class="book-card">
                    <div class="book-cover" style="background:linear-gradient(145deg,#123b45,#26746d);">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="book-info">
                        <span class="book-category">Ekonomi</span>
                        <h3>Ekonomi dan Bisnis</h3>
                        <p>Referensi manajemen dan dunia bisnis.</p>
                    </div>
                </div>

                <div class="book-card">
                    <div class="book-cover" style="background:linear-gradient(145deg,#45244f,#80518d);">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <div class="book-info">
                        <span class="book-category">Akuntansi</span>
                        <h3>Akuntansi</h3>
                        <p>Referensi keuangan dan pemeriksaan.</p>
                    </div>
                </div>

                <div class="book-card">
                    <div class="book-cover" style="background:linear-gradient(145deg,#70402b,#ae7650);">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="book-info">
                        <span class="book-category">Pendidikan</span>
                        <h3>Pendidikan dan Umum</h3>
                        <p>Referensi pengetahuan dan pembelajaran.</p>
                    </div>
                </div>

            </div>

            <div class="collection-note">
                <i class="fas fa-info-circle"></i>
                Koleksi yang ditampilkan merupakan gambaran kategori referensi.
                Untuk melihat data buku yang tersedia, silakan masuk ke sistem perpustakaan.
            </div>

        </div>
    </section>

    <!-- QUOTE -->
    <section class="quote-section">
        <div class="container">
            <div class="quote-content">
                <i class="fas fa-quote-left"></i>
                <h2>
                    Membaca adalah jendela dunia. Setiap halaman yang dibuka
                    merupakan langkah menuju pengetahuan dan masa depan yang lebih baik.
                </h2>
                <p>PERPUSTAKAAN DIGITAL UNIVERSITAS PRABUMULIH</p>
            </div>
        </div>
    </section>

    <!-- KONTAK -->
    <section class="contact" id="kontak">
        <div class="container">

            <div class="contact-layout">

                <div class="contact-intro">
                    <div class="section-label">
                        <i class="fas fa-headset"></i> Hubungi Kami
                    </div>

                    <h2>
                        Mari Terhubung dengan
                        <span>Perpustakaan</span>
                    </h2>

                    <p>
                        Punya pertanyaan mengenai layanan perpustakaan?
                        Temukan informasi institusi dan akses situs resmi
                        Universitas Prabumulih melalui informasi berikut.
                    </p>

                    <div class="contact-decoration">
                        <span></span>
                        Kami siap mendukung kegiatan literasimu
                    </div>
                </div>

                <div class="contact-cards">

                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div>
                            <h3>INSTITUSI</h3>
                            <p>Universitas Prabumulih</p>
                        </div>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h3>ALAMAT</h3>
                            <p>
                                Jalan Patra No. 50, Kelurahan Sukaraja,
                                Prabumulih Selatan, Sumatera Selatan
                            </p>
                        </div>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div>
                            <h3>WEBSITE UNIVERSITAS</h3>
                            <a href="https://unpra.ac.id" target="_blank" rel="noopener noreferrer">
                                unpra.ac.id <i class="fas fa-external-link-alt"></i>
                            </a>
                        </div>
                    </div>

                </div>

            </div>

            <div class="contact-cta">
                <p>Ingin menggunakan layanan Perpustakaan Digital Universitas Prabumulih?</p>
                <a href="{{ route('login') }}" class="btn btn-gold">
                    <i class="fas fa-sign-in-alt"></i>
                    Masuk ke Perpustakaan
                </a>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">

            <div class="footer-grid">

                <div class="footer-about">
                    <a href="#beranda" class="brand">
                        <div class="brand-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="brand-text">
                            <strong>PERPUSTAKAAN DIGITAL</strong>
                            <span>UNIVERSITAS PRABUMULIH</span>
                        </div>
                    </a>

                    <p>
                        Sistem Informasi Perpustakaan Digital Universitas
                        Prabumulih untuk mendukung kemudahan pengelolaan
                        koleksi buku dan pelayanan perpustakaan berbasis web.
                    </p>
                </div>

                <div>
                    <h3>Navigasi</h3>
                    <div class="footer-links">
                        <a href="#beranda">Beranda</a>
                        <a href="#tentang">Tentang Kami</a>
                        <a href="#layanan">Layanan</a>
                        <a href="#koleksi">Koleksi</a>
                        <a href="#kontak">Kontak</a>
                    </div>
                </div>

                <div>
                    <h3>Akses Pengguna</h3>
                    <div class="footer-links">
                        <a href="{{ route('login') }}">Login</a>
                        <a href="{{ route('register') }}">Daftar Anggota</a>
                        <a href="https://unpra.ac.id" target="_blank" rel="noopener noreferrer">
                            Website Universitas
                        </a>
                    </div>
                </div>

            </div>

            <div class="footer-bottom">
                <p>
                    © {{ date('Y') }} Perpustakaan Digital Universitas Prabumulih.
                    Seluruh hak cipta dilindungi.
                </p>
                <p>Dibangun untuk mendukung <span>budaya literasi.</span></p>
            </div>

        </div>
    </footer>

    <script>
        // NAVBAR SCROLL
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', function () {
            if (window.scrollY > 30) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // MOBILE MENU
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');
        const menuIcon = menuToggle.querySelector('i');

        menuToggle.addEventListener('click', function () {
            const isOpen = navMenu.classList.toggle('show');

            menuToggle.setAttribute('aria-expanded', isOpen);
            menuIcon.classList.toggle('fa-bars', !isOpen);
            menuIcon.classList.toggle('fa-times', isOpen);
        });

        // TUTUP MENU SETELAH LINK DIPILIH
        document.querySelectorAll('#navMenu a').forEach(function (link) {
            link.addEventListener('click', function () {
                navMenu.classList.remove('show');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-bars');
            });
        });

        // MENU AKTIF SESUAI SECTION
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-menu a[href^="#"]');

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    navLinks.forEach(function (link) {
                        link.classList.remove('active');

                        if (link.getAttribute('href') === '#' + entry.target.id) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        }, {
            rootMargin: '-30% 0px -60% 0px'
        });

        sections.forEach(function (section) {
            observer.observe(section);
        });
    </script>

</body>
</html>
