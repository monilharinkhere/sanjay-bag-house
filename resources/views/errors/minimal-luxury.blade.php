<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code ?? 'Error' }} — {{ $heading ?? 'Sanjay Bag House' }}</title>
    <link rel="icon" type="image/png" href="/images/brand/nsb6-favicon.png">
    <style>
        :root {
            color-scheme: dark;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
            background: radial-gradient(circle at 50% 35%, #1d2d21 0%, #0e1610 70%);
            color: #f2f1ec;
            font-family: 'Space Grotesk', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .card {
            width: 100%;
            max-width: 40rem;
            border-radius: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(20, 31, 23, 0.86);
            backdrop-filter: blur(18px);
            padding: 3rem 2.25rem;
            text-align: center;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.45);
        }
        .eyebrow {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.7rem;
            letter-spacing: 0.26em;
            text-transform: uppercase;
            color: #d8be8b;
            margin-bottom: 1rem;
        }
        .status-code {
            font-size: clamp(3.5rem, 10vw, 5.5rem);
            font-weight: 800;
            line-height: 0.95;
            letter-spacing: -0.04em;
            color: #f2f1ec;
            margin-bottom: 0.75rem;
        }
        h1 {
            font-size: clamp(1.5rem, 4vw, 2.15rem);
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 0.85rem;
        }
        p {
            font-size: 0.95rem;
            line-height: 1.65;
            color: #b8c4b9;
            max-width: 30rem;
            margin: 0 auto 2rem;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: center;
        }
        .btn-primary, .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.85rem 1.65rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-primary {
            background: #f2f1ec;
            color: #111813;
        }
        .btn-primary:hover { background: #ffffff; }
        .btn-secondary {
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #f2f1ec;
        }
        .btn-secondary:hover { background: rgba(255, 255, 255, 0.08); }
    </style>
</head>
<body>
    <main class="card">
        <img src="/images/brand/nsb6-mark.png" alt="NSB6" style="height: 3.5rem; width: auto; margin: 0 auto 1rem; display: block; object-fit: contain;">
        <div class="eyebrow">[ {{ strtoupper($siteSettings['store_name'] ?? config('app.name', 'SANJAY BAG HOUSE')) }} // STATUS {{ $code ?? '' }} ]</div>
        <div class="status-code">{{ $code ?? 'ERROR' }}</div>
        <h1>{{ $heading ?? 'Unable to Complete Request' }}</h1>
        <p>{{ $message ?? 'Please return to the storefront or try again in a moment.' }}</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn-primary">Return Home ↗</a>
            <a href="{{ url('/shop') }}" class="btn-secondary">Explore Catalog</a>
        </div>
    </main>
</body>
</html>
