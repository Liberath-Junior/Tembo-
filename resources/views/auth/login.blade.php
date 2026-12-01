
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in | TEMBO+</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: #f7f5ef;
            color: #242a25;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .visual {
            min-height: 100vh;
            position: relative;
            background:
                linear-gradient(180deg, rgba(14,38,29,.08), rgba(14,38,29,.82)),
                url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1400&q=85')
                center/cover;
            display: flex;
            align-items: flex-end;
            padding: 65px;
            color: white;
        }

        .visual-content { max-width: 480px; }

        .visual h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 4vw, 56px);
            line-height: 1.12;
            margin: 18px 0;
            font-weight: 500;
        }

        .visual p {
            color: #e1e7e1;
            font-size: 14px;
            line-height: 1.8;
            max-width: 390px;
        }

        .eyebrow {
            color: #e5a078;
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .panel {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 30px;
        }

        .form-wrap { width: 100%; max-width: 420px; }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #183d32;
            font-size: 23px;
            font-weight: 700;
            letter-spacing: -1px;
            text-decoration: none;
            margin-bottom: 65px;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 12px 12px 12px 3px;
            background: #183d32;
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 22px;
        }

        .brand span:last-child span { color: #c87545; }

        h1 {
            font-family: 'Playfair Display', serif;
            color: #183d32;
            font-size: 39px;
            font-weight: 600;
            margin: 0 0 10px;
        }

        .subtitle {
            color: #747a72;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 34px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #39453c;
            margin-bottom: 8px;
        }

        .field { margin-bottom: 21px; }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #deded5;
            border-radius: 5px;
            background: #fffefa;
            font: inherit;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        input:focus {
            border-color: #285847;
            box-shadow: 0 0 0 3px #28584715;
        }

        .password-wrap { position: relative; }

        .password-wrap input { padding-right: 70px; }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: none;
            color: #68746a;
            font-size: 12px;
            cursor: pointer;
            width: auto;
            padding: 5px;
        }

        .submit {
            width: 100%;
            padding: 15px;
            border: 0;
            border-radius: 5px;
            background: #183d32;
            color: white;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: .2s;
        }

        .submit:hover { background: #285847; }

        .error-box {
            background: #fff0ed;
            color: #a33e2c;
            border-left: 3px solid #c45c46;
            padding: 12px 15px;
            margin-bottom: 23px;
            font-size: 13px;
            line-height: 1.7;
        }

        .register {
            text-align: center;
            color: #747a72;
            font-size: 13px;
            margin-top: 27px;
        }

        .register a {
            color: #285847;
            font-weight: 700;
            text-decoration: none;
        }

        .back-home {
            display: inline-block;
            color: #747a72;
            text-decoration: none;
            font-size: 12px;
            margin-top: 35px;
        }

        @media (max-width: 800px) {
            body { grid-template-columns: 1fr; }
            .visual { display: none; }
            .panel { min-height: 100vh; }
            .brand { margin-bottom: 45px; }
        }

        @media (max-width: 450px) {
            .panel { padding: 35px 23px; }
            h1 { font-size: 34px; }
        }
    </style>
</head>

<body>

<section class="visual">
    <div class="visual-content">
        <span class="eyebrow">Welcome back to TEMBO+</span>
        <h2>Your restaurant. Your numbers. Your next move.</h2>
        <p>
            Pick up where you left off. Keep track of your restaurant's
            performance and make decisions with greater confidence.
        </p>
    </div>
</section>

<main class="panel">
    <div class="form-wrap">

        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">T</span>
            <span>TEMBO<span>+</span></span>
        </a>

        <h1>Welcome back.</h1>
        <p class="subtitle">
            Sign in to continue managing your restaurant.
        </p>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="field">
                <label for="email">Email address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="you@example.com"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    autofocus
                >
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >
                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                    >Show</button>
                </div>
            </div>

            <button type="submit" class="submit">
                Sign in to TEMBO+ &nbsp; →
            </button>
        </form>

        <div class="register">
            Don't have an account?
            <a href="{{ route('register') }}">Create one</a>
        </div>

        <a href="{{ route('home') }}" class="back-home">
            ← Back to home
        </a>

    </div>
</main>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const button = document.querySelector('.toggle-password');

        input.type = input.type === 'password' ? 'text' : 'password';
        button.textContent = input.type === 'password' ? 'Show' : 'Hide';
    }
</script>

</body>
</html>
