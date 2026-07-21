<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Casa Ronald McDonald Guatemala</title>
    <link rel="icon" href="/assets/donaciones/favicon-32.png" sizes="32x32">
    <link rel="icon" href="/assets/donaciones/favicon-192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="/assets/donaciones/favicon-192.png">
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
            --container: 1120px;
            --gutter: clamp(20px, 4vw, 58px);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--cream);
            color: var(--black);
            font-family: var(--font-text);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .header,
        .shell {
            width: min(calc(100% - (var(--gutter) * 2)), var(--container));
            margin: 0 auto;
        }

        .header {
            padding: 34px 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            width: clamp(125px, 10vw, 170px);
        }

        .button {
            position: relative;
            min-width: 214px;
            height: 54px;
            padding: 0 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--red);
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            clip-path: polygon(1% 6%, 18% 4%, 44% 3%, 70% 3%, 99% 7%, 98% 97%, 70% 94%, 36% 94%, 2% 98%);
        }

        .shell {
            padding: clamp(42px, 7vw, 96px) 0 120px;
        }

        .panel {
            max-width: 760px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: rgba(255, 255, 255, .34);
            padding: clamp(26px, 4vw, 46px);
        }

        h1 {
            margin: 0 0 18px;
            font-family: var(--font-display);
            font-size: clamp(36px, 5vw, 58px);
            line-height: .98em;
        }

        p {
            margin: 0;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.38em;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .secondary {
            min-height: 48px;
            border: 1px solid var(--line);
            border-radius: 5px;
            padding: 0 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fffef2;
            color: var(--black);
            font-size: 15px;
            font-weight: 700;
        }

        @media (max-width: 640px) {
            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .button,
            .secondary {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="{{ route('donations.index') }}" class="brand" aria-label="Casa Ronald McDonald Guatemala">
            <img src="/assets/donaciones/logo-guatemala.png" alt="Casa Ronald McDonald Guatemala">
        </a>
        <a class="button" href="https://casaronaldmcdonald.org.gt/">Regresar al inicio</a>
    </header>

    <main class="shell">
        <section class="panel">
            <h1>{{ $title }}</h1>
            <p>{{ $message }}</p>

            <div class="actions">
                <a class="secondary" href="{{ route('donations.index', ['nueva' => 1]) }}">Hacer una nueva donación</a>
                <a class="secondary" href="https://casaronaldmcdonald.org.gt/">Visitar Casa Ronald</a>
            </div>
        </section>
    </main>
</body>
</html>
