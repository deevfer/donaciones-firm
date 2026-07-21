<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resultado del pago</title>
    <style>
        body {
            margin: 0;
            background: #fffde9;
            color: #050505;
            font: 700 14px Arial, sans-serif;
        }

        .result {
            border: 1px solid #cfcfc4;
            border-radius: 6px;
            padding: 16px;
        }

        .result.is-approved {
            color: #147a35;
        }

        .result.is-failed,
        .result.is-cancelled {
            color: #ed1c29;
        }
    </style>
</head>
<body>
    <div class="result is-{{ $status }}">
        {{ $message }}
    </div>

    <script>
        window.parent.postMessage({
            type: "secureAcceptanceResult",
            status: @json($status),
            message: @json($message),
        }, window.location.origin);
    </script>
</body>
</html>
