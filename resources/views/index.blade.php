
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#071d46">
    <title>Perpustakaan Digital | Universitas Prabumulih</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #071d46;
            --navy-2: #102e64;
            --blue: #174b91;
            --blue-light: #eaf1ff;
            --gold: #e6b653;
            --gold-light: #f5d58f;
            --white: #ffffff;
            --text: #10264d;
            --muted: #667590;
            --background: #f4f7ff;
            --border: #e1e8f5;
            --shadow: 0 12px 35px rgba(10, 36, 83, .10);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: var(--background);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input {
            font: inherit;
        }

        .container {
            width: min(1200px, calc(100% - 48px));
            margin: 0 auto;
        }

        .section {
            padding: 85px 0;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #c28c2e;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            margin-bottom: 13px;
        }

        .section-label::before {
            content: "";
            width: 23px;
            height: 2px;
            background: var(--gold);
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: var(--navy);
            font-size: clamp(29px, 3.5vw, 39px);
            line-height: 1.2;
        }

        .section-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
            margin-top: 14px;
        }

        /* NAVBAR */
        .navbar {
            position: absolute;
            z-index: 100;
            top: 0;
            left: 0;
            width: 100%;
            height: 82px;
            background: rgba(5, 25, 61, .78);
            border-bottom: 1px solid rgba(255,255,255,.16);
            backdrop-filter: blur(12px);
        }

        .nav-inner {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            flex-shrink: 0;
        }

        .brand-symbol {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            color: var(--gold);
            font-size: 30px;
        }

        .brand-text strong {
            display: block;
            font-size: 14px;
            font-weight: 800;
            line-height: 1.35;
        }

        .brand-text span {
            display: block;
            color: rgba(255,255,255,.76);
            font-size: 10px;
            letter-spacing: .8px;
            margin-top: 3px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .nav-menu a {
            position: relative;
            color: rgba(255,255,255,.9);
            font-size: 13px;
            font-weight: 600;
            transition: .25s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: var(--gold-light);
        }

        .nav-menu a.active::after {
            content: "";
            position: absolute;
            width: 100%;
            height: 3px;
            left: 0;
            bottom: -12px;
            border-radius: 5px;
            background: var(--gold);
        }

        .login-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 23px;
            border-radius: 30px;
            background: linear-gradient(120deg, #f3cf7c, #e3ae48);
            color: #17294b !important;
            font-size: 13px !important;
            font-weight: 800 !important;
            box-shadow: 0 5px 15px rgba(230,182,83,.2);
            transition: .25s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(230,182,83,.3);
        }

        .menu-toggle {
            display: none;
            border: 0;
            background: transparent;
            color: white;
            font-size: 27px;
            cursor: pointer;
        }

        /* HERO */
        .hero {
            position: relative;
            min-height: 585px;
            padding-top: 82px;
            color: white;
            overflow: hidden;
            background:
                linear-gradient(90deg,
                    rgba(4, 22, 56, .98) 0%,
                    rgba(5, 28, 68, .96) 33%,
                    rgba(8, 35, 79, .73) 52%,
                    rgba(8, 35, 79, .12) 100%),
                url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg') center 43% / cover no-repeat;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(circle at 5% 25%, rgba(50,112,202,.23), transparent 28%),
                linear-gradient(0deg, rgba(5,24,59,.28), transparent 40%);
        }

        .hero::after {
            content: "";
            position: absolute;
            left: -90px;
            top: 160px;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 50%;
            box-shadow: 0 0 0 25px rgba(255,255,255,.025), 0 0 0 50px rgba(255,255,255,.02);
        }

        .hero-inner {
            position: relative;
            z-index: 2;
            min-height: 503px;
            display: flex;
            align-items: center;
        }

        .hero-copy {
            width: 53%;
            padding: 40px 0 58px;
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 13px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 30px;
            background: rgba(255,255,255,.08);
            color: #f5d58f;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
            margin-bottom: 24px;
        }

        .hero-kicker span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--gold);
        }

        .hero h1 {
            max-width: 650px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 5vw, 61px);
            line-height: 1.12;
            letter-spacing: -.8px;
            margin-bottom: 20px;
        }

        .hero h1 em {
            color: var(--gold);
            font-style: normal;
        }

        .hero-description {
            max-width: 520px;
            color: rgba(255,255,255,.83);
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        /* SEARCH */
        .search-box {
            display: flex;
            align-items: center;
            width: min(100%, 575px);
            height: 53px;
            padding: 5px;
            border-radius: 35px;
            background: white;
            box-shadow: 0 9px 25px rgba(0,0,0,.13);
        }

        .search-icon {
            padding-left: 16px;
            color: var(--navy);
            font-size: 22px;
        }

        .search-box input {
            width: 100%;
            min-width: 0;
            height: 100%;
            padding: 0 13px;
            border: 0;
            outline: none;
            color: var(--text);
            background: transparent;
            font-size: 13px;
        }

        .search-box input::placeholder {
            color: #929bad;
        }

        .search-box button {
            height: 43px;
            min-width: 95px;
            padding: 0 22px;
            border: 0;
            border-radius: 30px;
            background: linear-gradient(120deg, #f2cf7e, #dfa941);
            color: #17294b;
            font-weight: 800;
            cursor: pointer;
            transition: .25s;
        }

        .search-box button:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
        }

        .hero-benefits {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 22px;
            margin-top: 22px;
        }

        .hero-benefit {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255,255,255,.93);
            font-size: 12px;
            font-weight: 600;
        }

        .hero-benefit span {
            color: var(--gold);
            font-size: 19px;
        }

        .hero-dots {
            position: absolute;
            bottom: 29px;
            left: 50%;
            display: flex;
            gap: 9px;
        }

        .hero-dots span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255,255,255,.55);
        }

        .hero-dots span:first-child {
            background: var(--gold);
        }

        /* QUICK FEATURES */
        .quick-section {
            position: relative;
            z-index: 5;
            margin-top: -1px;
            background: linear-gradient(180deg, #eaf1ff 0%, #f4f7ff 100%);
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            transform: translateY(-28px);
            margin-bottom: -28px;
        }

        .quick-card {
            display: flex;
            align-items: center;
            gap: 19px;
            min-height: 91px;
            padding: 19px 25px;
            border: 1px solid rgba(215,226,245,.95);
            border-radius: 15px;
            background: rgba(255,255,255,.97);
            box-shadow: var(--shadow);
            transition: .25s;
        }

        .quick-card:hover {
            transform: translateY(-5px);
        }

        .quick-icon {
            width: 53px;
            height: 53px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            color: var(--blue);
            font-size: 31px;
        }

        .quick-card h3 {
            color: var(--navy);
            font-size: 15px;
            margin-bottom: 5px;
        }

        .quick-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        /* ABOUT AND QUICK ACCESS */
        .about-section {
            padding: 65px 0 75px;
            background:
                radial-gradient(circle at 100% 80%, rgba(204,219,250,.35), transparent 30%),
                #f4f7ff;
        }

        .about-layout {
            display: grid;
            grid-template-columns: 1fr 1.02fr .88fr;
            align-items: center;
            gap: 35px;
        }

        .about-image-wrap {
            position: relative;
            padding: 0 12px 12px 0;
        }

        .about-image {
            width: 100%;
            height: 275px;
            border-radius: 16px;
            background: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1000&q=85') center / cover no-repeat;
            box-shadow: var(--shadow);
        }

        .about-image-wrap::before {
            content: "";
            position: absolute;
            z-index: -1;
            left: -13px;
            top: -12px;
            width: 62px;
            height: 65%;
            border-radius: 14px;
            background: linear-gradient(180deg, #426cb0, #e8bd66);
        }

        .about-image-wrap::after {
            content: "";
            position: absolute;
            z-index: -1;
            right: 0;
            bottom: 0;
            width: 65%;
            height: 48%;
            border: 1px solid #d8b76f;
            border-radius: 14px;
        }

        .about-copy .section-title {
            font-size: clamp(27px, 3vw, 34px);
        }

        .about-copy p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
            margin-top: 13px;
        }

        .text-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-top: 20px;
            padding: 11px 19px;
            border-radius: 30px;
            background: linear-gradient(120deg, var(--navy), #174b91);
            color: white;
            font-size: 12px;
            font-weight: 700;
            transition: .25s;
        }

        .text-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 17px rgba(7,29,70,.2);
        }

        .quick-access {
            padding: 24px 25px;
            border-radius: 16px;
            background: linear-gradient(145deg, #071d46, #174b91);
            color: white;
            box-shadow: 0 15px 30px rgba(7,29,70,.17);
        }

        .quick-access h3 {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 19px;
            margin-bottom: 17px;
        }

        .quick-access h3 span {
            color: var(--gold);
            font-size: 25px;
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,.15);
            color: rgba(255,255,255,.94);
            font-size: 12px;
            transition: .2s;
        }

        .quick-link:last-child {
            border-bottom: 0;
            padding-bottom: 2px;
        }

        .quick-link:hover {
            color: var(--gold-light);
            padding-left: 5px;
        }

        .quick-link .link-icon {
            width: 24px;
            color: #d9e6ff;
            font-size: 18px;
        }

        .quick-link .arrow {
            margin-left: auto;
            font-size: 20px;
        }

        /* SERVICES */
        .services-section {
            padding: 75px 0;
            background: white;
        }

        .services-heading {
            margin-bottom: 30px;
        }

        .services-heading .section-title {
            font-size: 34px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .service-card {
            min-height: 180px;
            padding: 27px 24px;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: linear-gradient(145deg, #fff, #f4f7ff);
            box-shadow: 0 7px 20px rgba(10,36,83,.045);
            transition: .25s;
        }

        .service-card:hover {
            transform: translateY(-5px);
            border-color: #c9d7f0;
            box-shadow: var(--shadow);
        }

        .service-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: #e9f0ff;
            color: var(--blue);
            font-size: 24px;
            margin-bottom: 18px;
        }

        .service-card h3 {
            color: var(--navy);
            font-size: 15px;
            margin-bottom: 9px;
        }

        .service-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* COLLECTION */
        .collection-section {
            padding: 75px 0 80px;
            background: #f2f6ff;
        }

        .collection-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 20px;
            margin-bottom: 27px;
        }

        .collection-heading .section-title {
            font-size: 34px;
        }

        .see-all {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--navy-2);
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .see-all:hover {
            color: #c28c2e;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .book-card {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 112px;
            padding: 10px;
            border: 1px solid #e1e8f5;
            border-radius: 14px;
            background: white;
            box-shadow: 0 7px 17px rgba(10,36,83,.06);
            transition: .25s;
        }

        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow);
        }

        .book-image {
            width: 92px;
            height: 90px;
            flex-shrink: 0;
            border-radius: 9px;
            background-position: center;
            background-size: cover;
        }

        .book-card:nth-child(1) .book-image {
            background-image: url('https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=400&q=80');
        }

        .book-card:nth-child(2) .book-image {
            background-image: url('https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=400&q=80');
        }

        .book-card:nth-child(3) .book-image {
            background-image: url('https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&fit=crop&w=400&q=80');
        }

        .book-card:nth-child(4) .book-image {
            background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=400&q=80');
        }

        .book-info {
            min-width: 0;
        }

        .book-info h3 {
            color: var(--navy);
            font-size: 13px;
            line-height: 1.4;
            margin-bottom: 5px;
        }

        .book-info p {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.5;
        }

        .book-arrow {
            width: 25px;
            height: 25px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            margin-left: auto;
            border-radius: 50%;
            background: #eaf1ff;
            color: var(--blue);
            font-size: 16px;
        }

        /* QUOTE */
        .quote-section {
            padding: 30px 0;
            background: #f2f6ff;
        }

        .quote-box {
            position: relative;
            overflow: hidden;
            padding: 28px 35px;
            border-radius: 17px;
            background: linear-gradient(105deg, #061b43, #123c7e);
            color: white;
            text-align: center;
        }

        .quote-box::after {
            content: "▤";
            position: absolute;
            right: 35px;
            bottom: -38px;
            color: rgba(255,255,255,.08);
            font-size: 115px;
        }

        .quote-mark {
            color: var(--gold);
            font-family: Georgia, serif;
            font-size: 54px;
            line-height: .7;
            vertical-align: middle;
            margin-right: 10px;
        }

        .quote-box blockquote {
            position: relative;
            z-index: 1;
            display: inline;
            font-family: 'Playfair Display', serif;
            font-size: clamp(17px, 2.2vw, 24px);
            font-style: italic;
            line-height: 1.5;
        }

        .quote-box p {
            position: relative;
            z-index: 1;
            margin-top: 10px;
            color: rgba(255,255,255,.75);
            font-size: 11px;
            letter-spacing: .7px;
        }

        /* CONTACT */
        .contact-section {
            position: relative;
            padding: 65px 0 55px;
            overflow: hidden;
            background:
                radial-gradient(circle at 85% 40%, rgba(193,211,246,.45), transparent 30%),
                #f4f7ff;
        }

        .contact-layout {
            display: grid;
            grid-template-columns: 1.2fr 1fr auto;
            align-items: center;
            gap: 35px;
        }

        .contact-copy .section-title {
            font-size: 31px;
        }

        .contact-copy p {
            max-width: 430px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin-top: 10px;
        }

        .contact-details {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            color: var(--navy);
            font-size: 11px;
            line-height: 1.6;
        }

        .contact-item span {
            width: 19px;
            flex-shrink: 0;
            color: var(--blue);
            font-size: 17px;
            text-align: center;
        }

        .contact-item a:hover {
            color: #c28c2e;
        }

        .contact-action {
            white-space: nowrap;
        }

        .contact-action .login-button {
            padding: 15px 25px;
            font-size: 12px !important;
            box-shadow: 0 7px 18px rgba(195,145,54,.23);
        }

        /* FOOTER */
        .footer {
            padding: 23px 0;
            color: white;
            background: linear-gradient(100deg, #061a40, #0b2c65);
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .footer .brand-symbol {
            width: 38px;
            height: 38px;
            font-size: 25px;
        }

        .footer .brand-text strong {
            font-size: 12px;
        }

        .footer .brand-text span {
            font-size: 9px;
        }

        .footer-copy {
            color: rgba(255,255,255,.75);
            font-size: 10px;
            text-align: center;
        }

        .footer-tagline {
            color: rgba(255,255,255,.8);
            font-size: 10px;
            white-space: nowrap;
        }

        /* RESPONSIVE */
        @media (max-width: 1050px) {
            .nav-menu {
                gap: 20px;
            }

            .about-layout {
                grid-template-columns: 1fr 1fr;
            }

            .quick-access {
                grid-column: 1 / -1;
            }

            .quick-access-list {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                column-gap: 25px;
            }

            .contact-layout {
                grid-template-columns: 1fr 1fr;
            }

            .contact-action {
                grid-column: 1 / -1;
            }

            .book-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 760px) {
            .container {
                width: min(100% - 34px, 1200px);
            }

            .navbar {
                height: 72px;
            }

            .brand-symbol {
                width: 37px;
                font-size: 26px;
            }

            .brand-text strong {
                font-size: 12px;
            }

            .brand-text span {
                font-size: 9px;
            }

            .menu-toggle {
                display: block;
            }

            .nav-menu {
                position: absolute;
                display: none;
                top: 80px;
                left: 17px;
                right: 17px;
                padding: 22px;
                border: 1px solid rgba(255,255,255,.12);
                border-radius: 13px;
                background: #071d46;
                box-shadow: 0 15px 30px rgba(0,0,0,.25);
                flex-direction: column;
                align-items: stretch;
                gap: 21px;
            }

            .nav-menu.show {
                display: flex;
            }

            .nav-menu a {
                display: block;
            }

            .nav-menu a.active::after {
                display: none;
            }

            .login-button {
                width: fit-content;
            }

            .hero {
                min-height: auto;
                padding-top: 72px;
                background-position: 58% center;
            }

            .hero-inner {
                min-height: 0;
            }

            .hero-copy {
                width: 100%;
                padding: 100px 0 85px;
            }

            .hero h1 {
                font-size: clamp(39px, 9vw, 53px);
            }

            .hero-description {
                max-width: 500px;
                font-size: 13px;
            }

            .hero-dots {
                bottom: 25px;
            }

            .quick-grid {
                grid-template-columns: 1fr;
                gap: 11px;
                transform: translateY(-20px);
                margin-bottom: -20px;
            }

            .quick-card {
                min-height: 78px;
            }

            .about-layout {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .about-image {
                height: 280px;
            }

            .quick-access {
                grid-column: auto;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }

            .service-card {
                min-height: 0;
            }

            .contact-layout {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .contact-action {
                grid-column: auto;
            }

            .footer-inner {
                flex-direction: column;
                text-align: center;
            }

            .footer-copy {
                line-height: 1.7;
            }
        }

        @media (max-width: 480px) {
            .section {
                padding: 65px 0;
            }

            .hero-copy {
                padding-top: 85px;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero-benefits {
                gap: 13px;
            }

            .hero-benefit {
                font-size: 10px;
            }

            .search-box {
                height: 49px;
            }

            .search-box button {
                min-width: 72px;
                padding: 0 13px;
            }

            .search-box input {
                font-size: 11px;
            }

            .quick-card {
                padding: 15px 18px;
            }

            .quick-access-list {
                display: block;
            }

            .collection-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .book-grid {
                grid-template-columns: 1fr;
            }

            .book-card {
                min-height: 100px;
            }

            .book-image {
                width: 88px;
                height: 82px;
            }

            .quote-box {
                padding: 25px 19px;
            }

            .quote-box blockquote {
                font-size: 17px;
            }

            .contact-copy .section-title {
                font-size: 28px;
            }

            .contact-action .login-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container nav-inner">

            <a href="#beranda" class="brand">
                <div class="brand-symbol">♧</div>
                <div class="brand-text">
                    <strong>Perpustakaan Digital</strong>
                    <span>Universitas Prabumulih</span>
                </div>
            </a>

            <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
                ☰
            </button>

            <ul class="nav-menu" id="navMenu">
                <li><a href="#beranda" class="active">Beranda</a></li>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#layanan">Layanan</a></li>
                <li><a href="#koleksi">Koleksi</a></li>
                <li><a href="#kontak">Kontak</a></li>
                <li><a href="{{ url('/login') }}" class="login-button">♙ Login</a></li>
            </ul>

        </div>
    </nav>

    <!-- HERO -->
    <header class="hero" id="beranda">
        <div class="container hero-inner">

            <div class="hero-copy">

                <div class="hero-kicker">
                    <span></span>
                    UNIVERSITAS PRABUMULIH
                </div>

                <h1>
                    Temukan Dunia Ilmu dalam <em>Satu Ruang</em>
                </h1>

                <p class="hero-description">
                    Perpustakaan Digital Universitas Prabumulih hadir untuk
                    mendukung kegiatan belajar, penelitian, dan pengembangan
                    ilmu pengetahuan.
                </p>

                <form class="search-box" action="{{ url('/login') }}" method="GET">
                    <span class="search-icon">⌕</span>
                    <input
                        type="text"
                        name="cari"
                        placeholder="Cari buku, penulis, atau topik..."
                        aria-label="Cari buku"
                    >
                    <button type="submit">Cari</button>
                </form>

                <div class="hero-benefits">
                    <div class="hero-benefit">
                        <span>▤</span> Akses Mudah
                    </div>
                    <div class="hero-benefit">
                        <span>ϟ</span> Cepat & Efisien
                    </div>
                    <div class="hero-benefit">
                        <span>♢</span> Terpercaya
                    </div>
                </div>

            </div>

            <div class="hero-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>

        </div>
    </header>

    <!-- KEUNGGULAN -->
    <div class="quick-section">
        <div class="container">

            <div class="quick-grid">

                <div class="quick-card">
                    <div class="quick-icon">▤</div>
                    <div>
                        <h3>Katalog Lengkap</h3>
                        <p>Ribuan koleksi buku digital dan cetak</p>
                    </div>
                </div>

                <div class="quick-card">
                    <div class="quick-icon">▣</div>
                    <div>
                        <h3>Peminjaman Online</h3>
                        <p>Lebih praktis dan mudah</p>
                    </div>
                </div>

                <div class="quick-card">
                    <div class="quick-icon">☏</div>
                    <div>
                        <h3>Dukungan Layanan</h3>
                        <p>Siap membantu Anda</p>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- TENTANG PERPUSTAKAAN -->
    <section class="about-section" id="tentang">
        <div class="container">

            <div class="about-layout">

                <div class="about-image-wrap">
                    <div class="about-image"></div>
                </div>

                <div class="about-copy">
                    <div class="section-label">Tentang Perpustakaan</div>

                    <h2 class="section-title">
                        Mendukung Budaya Literasi di Era Digital
                    </h2>

                    <p>
                        Perpustakaan Digital Universitas Prabumulih merupakan
                        sarana informasi modern yang dirancang untuk memberikan
                        akses pengetahuan secara lebih mudah dan cepat.
                    </p>

                    <p>
                        Melalui sistem ini, mahasiswa dapat mencari koleksi
                        buku, mengajukan peminjaman, dan memantau aktivitas
                        perpustakaan secara terintegrasi.
                    </p>

                    <a href="#layanan" class="text-button">
                        Selengkapnya <span>→</span>
                    </a>
                </div>

                <div class="quick-access">
                    <h3><span>ϟ</span> Akses Cepat</h3>

                    <div class="quick-access-list">
                        <a href="#koleksi" class="quick-link">
                            <span class="link-icon">▤</span>
                            <span>Koleksi Buku</span>
                            <span class="arrow">›</span>
                        </a>

                        <a href="{{ url('/login') }}" class="quick-link">
                            <span class="link-icon">▣</span>
                            <span>E-Journal</span>
                            <span class="arrow">›</span>
                        </a>

                        <a href="#layanan" class="quick-link">
                            <span class="link-icon">♧</span>
                            <span>Panduan Pengguna</span>
                            <span class="arrow">›</span>
                        </a>

                        <a href="#kontak" class="quick-link">
                            <span class="link-icon">ⓘ</span>
                            <span>FAQ dan Bantuan</span>
                            <span class="arrow">›</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- LAYANAN -->
    <section class="services-section" id="layanan">
        <div class="container">

            <div class="services-heading">
                <div class="section-label">Layanan Kami</div>
                <h2 class="section-title">Layanan untuk Kebutuhan Anda</h2>
                <p class="section-description">
                    Nikmati kemudahan layanan perpustakaan melalui sistem
                    informasi yang terintegrasi.
                </p>
            </div>

            <div class="services-grid">

                <div class="service-card">
                    <div class="service-icon">⌕</div>
                    <h3>Pencarian Buku</h3>
                    <p>
                        Temukan koleksi buku berdasarkan judul, penulis,
                        kategori, dan informasi ketersediaan.
                    </p>
                </div>

                <div class="service-card">
                    <div class="service-icon">▣</div>
                    <h3>Peminjaman & Pengembalian</h3>
                    <p>
                        Ajukan peminjaman buku dan pantau proses pengembalian
                        melalui akun anggota.
                    </p>
                </div>

                <div class="service-card">
                    <div class="service-icon">♧</div>
                    <h3>Notifikasi Pengingat</h3>
                    <p>
                        Dapatkan informasi mengenai status peminjaman,
                        batas pengembalian, dan pemberitahuan lainnya.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- KOLEKSI UNGGULAN -->
    <section class="collection-section" id="koleksi">
        <div class="container">

            <div class="collection-heading">
                <div>
                    <div class="section-label">Koleksi Unggulan</div>
                    <h2 class="section-title">Ragam Koleksi Perpustakaan</h2>
                </div>

                <a href="{{ url('/login') }}" class="see-all">
                    Lihat Semua <span>→</span>
                </a>
            </div>

            <div class="book-grid">

                <a href="{{ url('/login') }}" class="book-card">
                    <div class="book-image"></div>
                    <div class="book-info">
                        <h3>Buku Akademik</h3>
                        <p>Referensi pembelajaran</p>
                    </div>
                    <span class="book-arrow">›</span>
                </a>

                <a href="{{ url('/login') }}" class="book-card">
                    <div class="book-image"></div>
                    <div class="book-info">
                        <h3>Ilmu Pengetahuan</h3>
                        <p>Wawasan lebih luas</p>
                    </div>
                    <span class="book-arrow">›</span>
                </a>

                <a href="{{ url('/login') }}" class="book-card">
                    <div class="book-image"></div>
                    <div class="book-info">
                        <h3>Teknologi</h3>
                        <p>Informasi dan inovasi</p>
                    </div>
                    <span class="book-arrow">›</span>
                </a>

                <a href="{{ url('/login') }}" class="book-card">
                    <div class="book-image"></div>
                    <div class="book-info">
                        <h3>Referensi Umum</h3>
                        <p>Untuk semua kalangan</p>
                    </div>
                    <span class="book-arrow">›</span>
                </a>

            </div>

        </div>
    </section>

    <!-- KUTIPAN -->
    <section class="quote-section">
        <div class="container">

            <div class="quote-box">
                <span class="quote-mark">“</span>
                <blockquote>
                    Membaca adalah jendela dunia, dan pengetahuan adalah kunci masa depan.
                </blockquote>
                <p>— PERPUSTAKAAN UNIVERSITAS PRABUMULIH —</p>
            </div>

        </div>
    </section>

    <!-- KONTAK -->
    <section class="contact-section" id="kontak">
        <div class="container">

            <div class="contact-layout">

                <div class="contact-copy">
                    <div class="section-label">Kontak Kami</div>

                    <h2 class="section-title">
                        Mulai Jelajahi Perpustakaan
                    </h2>

                    <p>
                        Akses sistem informasi perpustakaan untuk menemukan
                        koleksi buku dan menikmati layanan terbaik dari kami.
                        Hubungi kami jika membutuhkan informasi lebih lanjut.
                    </p>
                </div>

                <div class="contact-details">

                    <div class="contact-item">
                        <span>⌖</span>
                        <div>
                            Alamat Perpustakaan<br>
                            <strong>Universitas Prabumulih</strong>
                            <br>
                            <small>Silakan sesuaikan dengan alamat resmi kampus.</small>
                        </div>
                    </div>

                    <div class="contact-item">
                        <span>✉</span>
                        <div>
                            <a href="mailto:perpustakaan@unpra.ac.id">
                                perpustakaan@unpra.ac.id
                            </a>
                        </div>
                    </div>

                    <div class="contact-item">
                        <span>◎</span>
                        <div>
                            <a href="https://www.unpra.ac.id" target="_blank" rel="noopener noreferrer">
                                www.unpra.ac.id
                            </a>
                        </div>
                    </div>

                </div>

                <div class="contact-action">
                    <a href="{{ url('/login') }}" class="login-button">
                        Login ke Sistem <span>→</span>
                    </a>
                </div>

            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container footer-inner">

            <a href="#beranda" class="brand">
                <div class="brand-symbol">♧</div>
                <div class="brand-text">
                    <strong>Perpustakaan Digital</strong>
                    <span>Universitas Prabumulih</span>
                </div>
            </a>

            <div class="footer-copy">
                © {{ date('Y') }} Perpustakaan Digital Universitas Prabumulih.
                Semua hak dilindungi.
            </div>

            <div class="footer-tagline">
                Knowledge · Literacy · Technology
            </div>

        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');

        menuToggle.addEventListener('click', function () {
            navMenu.classList.toggle('show');

            menuToggle.textContent = navMenu.classList.contains('show')
                ? '✕'
                : '☰';
        });

        document.querySelectorAll('#navMenu a').forEach(function (link) {
            link.addEventListener('click', function () {
                navMenu.classList.remove('show');
                menuToggle.textContent = '☰';
            });
        });
    </script>

</body>
</html>
