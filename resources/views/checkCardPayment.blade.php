<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="
width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Plans</title>
</head>
<body>

<script src="https://test.oppwa.com/v1/paymentWidgets.js?checkoutId={{$checkoutId}}"></script>
<form action="{{route('hyperpay_results',['checkoutId'=>$checkoutId])}}"
      id="form_id" class="paymentWidgets" data-brands="VISA MASTER AMEX MADA"></form>
</body>
</html>
