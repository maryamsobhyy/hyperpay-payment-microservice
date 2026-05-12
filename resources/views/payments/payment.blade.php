<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pay securely — HyperPay</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 640px; margin: 2rem auto; padding: 0 1rem; color: #1a1a1a; }
        .muted { color: #555; font-size: 0.9rem; }
        .pill { display: inline-block; background: #f2f4f7; padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.85rem; }
        pre.note { white-space: pre-wrap; font-size: 0.78rem; background: #fafafa; padding: 1rem; border-radius: 8px; }
    </style>
    {{-- wpwlOptions must be declared before loading paymentWidgets.js --}}
    <script>
        var wpwlOptions = {
            paymentTarget: "_top"
        }
    </script>
</head>
<body>
<h1>Complete payment</h1>
<p class="muted">Amount: <strong>{{ $amount }}</strong> {{ config('hyperpay_checkout.currency') }}
    · Channel: <span class="pill">{{ $channel }}</span></p>

<form action="{{ $shopperResultUrl }}" class="paymentWidgets" data-brands="MADA VISA MASTER" method="POST">
    @csrf
</form>

<script src="{{ $widgetScriptSrc }}"></script>

<p class="muted">3-D Secure redirects open in full window (<code>_top</code>) so authentication can complete cleanly.</p>

<pre class="note" aria-label="Sandbox test PANs">Sandbox test PANs — use only against HyperPay test realm:
VISA:   4012000033330026
MASTER: 5123450000000008
FAIL:   5204730000002514
MADA:   4464040000000007

MADA PAN: visit /payment?channel=mada&amp;amount={{ $amount }} before paying.</pre>

<p class="muted">Checkout reference: {{ $checkoutId }}</p>
</body>
</html>
