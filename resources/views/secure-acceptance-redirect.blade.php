<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Redirigiendo al pago seguro | Casa Ronald McDonald Guatemala</title>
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
            --black: #050505;
            --muted: #666;
            --line: #cfcfc4;
            --font-text: "Audrey Text", Arial, sans-serif;
            --font-display: "Audrey Display", "Audrey Text", Arial, sans-serif;
            --container: 760px;
            --gutter: clamp(20px, 5vw, 58px);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: var(--cream);
            color: var(--black);
            font-family: var(--font-text);
            letter-spacing: 0;
        }

        .redirect-shell {
            width: min(calc(100% - (var(--gutter) * 2)), var(--container));
            display: grid;
            gap: 28px;
        }

        .brand {
            width: 150px;
        }

        .brand img {
            display: block;
            max-width: 100%;
        }

        .redirect-card {
            border: 1px solid var(--line);
            border-radius: 6px;
            background: rgba(255, 255, 255, .32);
            padding: clamp(24px, 4vw, 42px);
            display: grid;
            gap: 16px;
        }

        h1 {
            margin: 0;
            font-family: var(--font-display);
            font-size: clamp(28px, 5vw, 44px);
            line-height: 1em;
        }

        p {
            margin: 0;
            color: var(--muted);
            font-size: 16px;
            line-height: 1.4em;
        }

        .pay-button {
            width: 100%;
            height: 46px;
            border: 0;
            border-radius: 5px;
            background: var(--red);
            color: #fff;
            font: 700 14px var(--font-text);
            cursor: pointer;
        }
    </style>
</head>
<body>
    <main class="redirect-shell">
        <a class="brand" href="{{ route('donations.index') }}" aria-label="Casa Ronald McDonald Guatemala">
            <img src="/assets/donaciones/logo-guatemala.png" alt="Casa Ronald McDonald Guatemala">
        </a>

        <section class="redirect-card" aria-label="Redirección a pago seguro">
            <h1>Abriendo pago seguro</h1>
            <p>Te estamos enviando a Visa Secure Acceptance para completar tu donación de Q{{ number_format((float) $donation->amount, 2, '.', '') }}.</p>
            <p>Si la redirección no inicia automáticamente, usa el botón para continuar.</p>

            <form id="secure-acceptance-form" method="post" action="{{ $endpoint }}">
                @foreach ($fields as $name => $value)
                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @endforeach

                <button class="pay-button" type="submit">Continuar al pago seguro</button>
            </form>
        </section>
    </main>

    <script>
        window.addEventListener("load", () => {
            document.getElementById("secure-acceptance-form").submit();
        });
    </script>
</body>
</html>
