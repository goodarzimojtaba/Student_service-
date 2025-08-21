<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خطا</title>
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
                src: url("https://yarjani19.com/fonts/IRANSans.ttf")format("Truetype");
                src: url("https://yarjani19.com/fonts/IRANSans.woff")format("woff");
                src: url("https://yarjani19.com/fonts/IRANSans.woff2")format("woff2");
            }
            </style>

            <h3 style="font-family:Vazir;color:red;">تراکنش با خطا مواجه شد</3>
            <h4 style="font-family:Vazir;">لطفا مجددا تلاش کنید یا از روش پرداخت از کارتخوان استفاده نمایید</h4>
            <br>
                        <br> 
                        <form method="POST" action="{{ route('start_pay', ['payment' => $payment->id]) }}">   
        <button style="font-family:Vazir" type="submit" name="submit" class="signup-btn">پرداخت اینترنتی -آنلاین</button>
        </form>
        <br>
        <form>
     <button style="font-family:Vazir" type="submit" name="submit" class="signup-btn">پرداخت از کارتخوان</button>
        </form>
      


    </div>
</body>
</html>

