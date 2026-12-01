<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TEMBO+ | Better decisions start in your kitchen</title>
    <meta name="description" content="TEMBO+ helps restaurant owners understand sales, food costs, expenses and profitability.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #183d32;
            --green-light: #285847;
            --cream: #f7f5ef;
            --paper: #fffefa;
            --orange: #c87545;
            --text: #242a25;
            --muted: #747a72;
            --line: #e8e5dc;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: var(--cream);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(1160px, 90%);
            margin: auto;
        }

        /* Navigation */

        .navbar {
            height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--green);
        }

        .brand-mark {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            background: var(--green);
            color: #fff;
            border-radius: 12px 12px 12px 3px;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
        }

        .brand-name {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .brand-name span {
            color: var(--orange);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 34px;
            font-size: 14px;
            color: #555e55;
        }

        .nav-links a:hover {
            color: var(--orange);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 22px;
            font-size: 14px;
            font-weight: 600;
        }

        .login-link {
            color: var(--green);
        }

        .button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 13px 22px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            transition: .2s ease;
        }

        .button-primary {
            background: var(--green);
            color: white;
        }

        .button-primary:hover {
            background: var(--green-light);
            transform: translateY(-2px);
        }

        .button-outline {
            border: 1px solid rgba(255,255,255,.65);
            color: white;
        }

        /* Hero */

        .hero {
            padding: 55px 0 85px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1.05fr;
            align-items: center;
            gap: 65px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--orange);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .eyebrow::before {
            content: "";
            width: 25px;
            height: 1px;
            background: var(--orange);
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .hero h1 {
            font-size: clamp(43px, 5.2vw, 67px);
            line-height: 1.09;
            letter-spacing: -1.8px;
            color: var(--green);
            max-width: 590px;
        }

        .hero h1 em {
            color: var(--orange);
            font-weight: 500;
        }

        .hero-description {
            color: var(--muted);
            font-size: 16px;
            line-height: 1.9;
            max-width: 490px;
            margin: 25px 0 31px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }

        .text-link {
            color: var(--green);
            font-weight: 700;
            font-size: 14px;
        }

        .text-link span {
            color: var(--orange);
            margin-left: 5px;
        }

        .hero-note {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 36px;
            color: var(--muted);
            font-size: 12px;
        }

        .note-dot {
            width: 8px;
            height: 8px;
            background: #6c956b;
            border-radius: 50%;
        }

        /* Hero photography */

        .hero-visual {
            position: relative;
            min-height: 485px;
        }

        .hero-image {
            position: absolute;
            inset: 0 0 25px 35px;
            width: calc(100% - 35px);
            height: calc(100% - 25px);
            object-fit: cover;
            border-radius: 48% 48% 5px 5px;
        }

        .image-label {
            position: absolute;
            left: 0;
            bottom: 0;
            background: var(--paper);
            padding: 19px 23px;
            width: 235px;
            box-shadow: 0 12px 35px #1b30221c;
        }

        .image-label small {
            display: block;
            color: var(--orange);
            text-transform: uppercase;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 7px;
        }

        .image-label strong {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            color: var(--green);
        }

        .image-decoration {
            position: absolute;
            right: -16px;
            top: 40px;
            width: 95px;
            height: 95px;
            border: 1px solid #c8754560;
            border-radius: 50%;
            z-index: -1;
        }

        /* Intro strip */

        .intro-strip {
            background: var(--green);
            color: white;
            padding: 27px 0;
        }

        .strip-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .strip-content p {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
        }

        .strip-content span {
            font-size: 12px;
            color: #c7d3ca;
            letter-spacing: 1px;
        }

        /* Features */

        .features {
            padding: 100px 0;
            background: var(--paper);
        }

        .section-heading {
            max-width: 620px;
            margin-bottom: 48px;
        }

        .section-heading h2 {
            color: var(--green);
            font-size: clamp(34px, 4vw, 46px);
            line-height: 1.2;
            margin-bottom: 17px;
        }

        .section-heading p {
            color: var(--muted);
            line-height: 1.8;
            font-size: 15px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature {
            border: 1px solid var(--line);
            padding: 30px 27px;
            min-height: 230px;
            background: #fff;
            transition: .2s ease;
        }

        .feature:hover {
            transform: translateY(-5px);
            border-color: #c8d4c9;
        }

        .feature-number {
            color: var(--orange);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .feature h3 {
            color: var(--green);
            font-size: 23px;
            margin: 25px 0 12px;
        }

        .feature p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        /* Closing section */

        .closing {
            padding: 85px 0;
            background: var(--cream);
        }

        .closing-box {
            background: #eaece3;
            padding: 55px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
        }

        .closing h2 {
            color: var(--green);
            font-size: 36px;
            max-width: 550px;
            line-height: 1.2;
        }

        .closing p {
            color: var(--muted);
            margin-top: 13px;
            line-height: 1.7;
            font-size: 14px;
        }

        footer {
            background: var(--green);
            color: white;
            padding: 30px 0;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            font-size: 12px;
            color: #c7d3ca;
        }

        .footer-brand {
            color: white;
            font-weight: 700;
            font-size: 17px;
        }

        .footer-brand span {
            color: #e5a078;
        }

        @media (max-width: 850px) {
            .nav-links {
                display: none;
            }

            .hero-grid {
                grid-template-columns: 1fr;
                gap: 45px;
            }

            .hero-visual {
                min-height: 420px;
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .strip-content {
                flex-direction: column;
                text-align: center;
            }

            .closing-box {
                flex-direction: column;
                align-items: flex-start;
                padding: 38px 28px;
            }
        }

        @media (max-width: 560px) {
            .navbar {
                height: 72px;
            }

            .brand-name {
                font-size: 19px;
            }

            .nav-actions {
                gap: 13px;
                font-size: 13px;
            }

            .nav-actions .button {
                padding: 10px 13px;
            }

            .hero {
                padding: 38px 0 60px;
            }

            .hero h1 {
                font-size: 45px;
            }

            .hero-visual {
                min-height: 340px;
            }

            .image-label {
                width: 195px;
                padding: 15px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .features {
                padding: 70px 0;
            }

            .footer-content {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<header class="container">
    <nav class="navbar">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">T</span>
            <span class="brand-name">TEMBO<span>+</span></span>
        </a>

        <div class="nav-links">
            <a href="#why-tembo">Why TEMBO+</a>
            <a href="#features">What it does</a>
            <a href="#about">Our approach</a>
        </div>

        <div class="nav-actions">
            <a href="{{ route('login') }}" class="login-link">Log in</a>
            <a href="{{ route('register') }}" class="button button-primary">Get started</a>
        </div>
    </nav>
</header>

<main>
    <section class="hero container" id="why-tembo">
        <div class="hero-grid">

            <div class="hero-copy">
                <div class="eyebrow">Made for restaurant owners</div>

                <h1>
                    Run your kitchen.
                    <em>Understand your numbers.</em>
                </h1>

                <p class="hero-description">
                    A busy restaurant does not always mean a profitable one.
                    TEMBO+ helps you see where your money comes from,
                    what it costs to serve each meal, and where your business
                    can do better.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('register') }}" class="button button-primary">
                        Start managing better &nbsp; →
                    </a>

                    <a href="#features" class="text-link">
                        Explore TEMBO+ <span>↓</span>
                    </a>
                </div>

                <div class="hero-note">
                    <span class="note-dot"></span>
                    <span>Practical financial insight for everyday restaurant operations.</span>
                </div>
            </div>

            <div class="hero-visual">
                <img
                    class="hero-image"
                    src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=85"
                    alt="Warmly lit restaurant dining space"
                >

                <div class="image-decoration"></div>

                <div class="image-label">
                    <small>Better business decisions</small>
                    <strong>Know more than your daily sales.</strong>
                </div>
            </div>

        </div>
    </section>

    <section class="intro-strip">
        <div class="container strip-content">
            <p>Good food brings people in. Good decisions keep business growing.</p>
            <span>BUILT WITH RESTAURANT REALITIES IN MIND</span>
        </div>
    </section>

    <section class="features" id="features">
        <div class="container">

            <div class="section-heading">
                <div class="eyebrow">Your business, more clearly</div>
                <h2>Know what is happening behind every plate.</h2>
                <p>
                    Bring your everyday restaurant records together and turn
                    them into information you can actually use.
                </p>
            </div>

            <div class="feature-grid">

                <article class="feature">
                    <span class="feature-number">01 / SALES</span>
                    <h3>Follow your money</h3>
                    <p>
                        Record sales and understand how revenue changes
                        across days and reporting periods.
                    </p>
                </article>

                <article class="feature">
                    <span class="feature-number">02 / FOOD COSTS</span>
                    <h3>Understand meal costs</h3>
                    <p>
                        Estimate the ingredient cost of each meal using
                        its recipe and recorded ingredient prices.
                    </p>
                </article>

                <article class="feature">
                    <span class="feature-number">03 / EXPENSES</span>
                    <h3>Keep expenses visible</h3>
                    <p>
                        Track rent, wages, utilities, supplies and other
                        operating costs in one place.
                    </p>
                </article>

                <article class="feature">
                    <span class="feature-number">04 / PROFITABILITY</span>
                    <h3>See what earns</h3>
                    <p>
                        Compare meal revenue with estimated food costs
                        to understand which meals perform better.
                    </p>
                </article>

                <article class="feature">
                    <span class="feature-number">05 / INSIGHTS</span>
                    <h3>Spot important changes</h3>
                    <p>
                        Identify rising ingredient costs, expense patterns
                        and changes in your business performance.
                    </p>
                </article>

                <article class="feature">
                    <span class="feature-number">06 / AI SUPPORT</span>
                    <h3>Ask better questions</h3>
                    <p>
                        Get clear explanations of your recorded business
                        information and practical suggestions in English
                        or Kiswahili.
                    </p>
                </article>

            </div>
        </div>
    </section>

    <section class="closing" id="about">
        <div class="container">
            <div class="closing-box">
                <div>
                    <div class="eyebrow">A clearer way to manage</div>
                    <h2>Your restaurant deserves more than guesswork.</h2>
                    <p>
                        Start making decisions with a better understanding
                        of your sales, costs and expenses.
                    </p>
                </div>

                <a href="{{ route('register') }}" class="button button-primary">
                    Get started with TEMBO+ →
                </a>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container footer-content">
        <div class="footer-brand">TEMBO<span>+</span></div>
        <p>Restaurant management, with clearer financial insight.</p>
        <p>© {{ date('Y') }} TEMBO+. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
