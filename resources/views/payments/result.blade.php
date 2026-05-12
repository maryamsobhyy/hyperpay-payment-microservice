<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment result</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 640px; margin: 2rem auto; padding: 0 1rem; }
        .ok { background: #e8f5e9; border: 1px solid #81c784; padding: 1rem; border-radius: 8px; }
        .bad { background: #ffebee; border: 1px solid #ef9a9a; padding: 1rem; border-radius: 8px; }
        .meta { font-size: 0.9rem; color: #444; margin-top: 1rem; }
        code { background: #f5f5f5; padding: 0.1rem 0.35rem; border-radius: 4px; }
    </style>
</head>
<body>
@if($success)
    <div class="ok" role="status">
        <strong>Success</strong>
        <p>Your payment was processed (result code starts with <code>000.</code>).</p>
    </div>
@else
    <div class="bad" role="alert">
        <strong>Could not confirm success</strong>
        <p>Either the payment was declined, is still pending, or we could not read a successful HyperPay code.</p>
    </div>
@endif

<div class="meta">
    <p><strong>result.code:</strong> {{ $result_code ?? '—' }}</p>
    @if(!empty($description))
        <p><strong>Description:</strong> {{ $description }}</p>
    @endif
    <p><strong>Mapped status (service layer):</strong> <code>{{ $mapped ?? '—' }}</code>
        <span style="color:#666"> — business mapping: success / pending / failed</span></p>
    @if(!empty($billing_note))
        <p><strong>Note:</strong> {{ $billing_note }}</p>
    @endif
</div>

<p style="margin-top:2rem"><a href="{{ url('/payment') }}">Start a new payment</a></p>
</body>
</html>
