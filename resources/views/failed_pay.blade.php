<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>توجه</title>
    <link rel="stylesheet" href="https://yarjani19.com/assets/style_mobile.css">
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="" alt="">
        </div>
        <style>
            @font-face {
                font-family: "Vazir";
                src: url("https://yarjani19.com/mark/fonts/Vazir.ttf")format("Truetype");
                src: url("https://yarjani19.com/mark/fonts/Vazir.woff")format("woff");
                src: url("https://yarjani19.com/mark/fonts/Vazir.woff2")format("woff2");
            }
            </style>
            <h2 style="font-family:Vazir;color:red;">خطای تراکنش </h2>
            <span style="font-family:Vazir;"> شناسه تراکنش: {{ $transaction->transaction_id }}</span><br>
            <br>
            <span style="font-family:Vazir;">مبلغ : {{$transaction->amount}}</span>
            <br>
            <h5 style="font-family:Vazir;color:">تراکنش با خطا مواجه شد</h5>
        <br>
        <form  method="POST" action="{{route('logout')}}">
            @csrf
        <button style="font-family:Vazir" type="submit" name="submit" class="signup-btn">خروج</button>
        </form>
    </div>
</body>
</html>
