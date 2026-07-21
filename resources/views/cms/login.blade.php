<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar | Donaciones Firm</title>
    <link rel="icon" href="/assets/donaciones/favicon-32.png" sizes="32x32">
    <style>
        @font-face {
            font-family: "Audrey Text";
            src: url("/assets/donaciones/AudreyText-RegularWEB.woff2") format("woff2");
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: "Audrey Display";
            src: url("/assets/donaciones/AudreyDisplay-BoldWEB.woff2") format("woff2");
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }

        :root {
            --cream: #fffde9;
            --red: #ed1c29;
            --ink: #111;
            --muted: #666;
            --line: #e6e3d3;
            --beige: #f2ead4;
            --page-bg: #f8f3e4;
            --font-text: "Audrey Text", Arial, sans-serif;
            --font-display: "Audrey Display", "Audrey Text", Arial, sans-serif;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: linear-gradient(180deg, var(--beige) 0 44%, var(--page-bg) 44% 100%);
            color: var(--ink);
            font-family: var(--font-text);
        }

        .login-card {
            width: min(100%, 430px);
            border: 1px solid rgba(0, 0, 0, .04);
            border-radius: 12px;
            background: var(--cream);
            padding: 34px;
            box-shadow: 0 24px 58px rgba(88, 68, 40, .14);
        }

        img {
            width: 132px;
            margin-bottom: 28px;
        }

        h1 {
            margin: 0 0 8px;
            font-family: var(--font-display);
            font-size: 36px;
            line-height: 1em;
        }

        p {
            margin: 0 0 24px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.4em;
        }

        form {
            display: grid;
            gap: 14px;
        }

        label {
            display: grid;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
        }

        input {
            width: 100%;
            min-height: 48px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            padding: 0 12px;
            outline: 0;
            font-size: 15px;
        }

        input:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(237, 28, 41, .1);
        }

        .check {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 400;
        }

        .check input {
            width: 16px;
            min-height: 16px;
        }

        button {
            min-height: 50px;
            border: 0;
            border-radius: 8px;
            background: var(--red);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        .errors {
            margin-bottom: 16px;
            border-radius: 8px;
            padding: 12px;
            background: rgba(237, 28, 41, .1);
            color: var(--red);
            font-size: 13px;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <section class="login-card" aria-label="Ingreso a Donaciones">
        <img src="/assets/donaciones/logo-guatemala.png" alt="Firm">
        <h1>Donaciones</h1>
        <p>Ingresa para administrar donaciones, usuarios, Visa y transferencias bancarias.</p>

        @if($errors->any())
            <div class="errors">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="post" action="{{ route('cms.login.store') }}">
            @csrf
            <label>
                Correo electrónico
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            </label>

            <label>
                Contraseña
                <input type="password" name="password" required>
            </label>

            <label class="check">
                <input type="checkbox" name="remember" value="1">
                Mantener sesión iniciada
            </label>

            <button type="submit">Ingresar</button>
        </form>
    </section>
</body>
</html>
