<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد</title>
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

            <h3 style="font-family:Vazir;color:green;">درخواست شما ثبت شد </3>
            <h4 style="font-family:Vazir;">کد ملی </h4>
            <br>
            <h2 style="font-family:Vazir;color:green">{{$user->nationalCode}}</h2>
                        <h4 style="font-family:Vazir;">جناب آقای. {{$user->lastName}}</h4>
                        <br>       
        <h4 style="font-family:Vazir;">جهت دریافت کد رهگیری بر روی دکمه ی مرحله ی بعد کلیک کنید</h4>
        <br>
                       <form method="GET" action="https://formafzar.com/form/egvax">   
                            @csrf
        <button style="font-family:Vazir" type="submit" name="submit" class="signup-btn">مرحله بعد و صدور کد رهگیری </button>
        </form>
        <br>



    </div>
</body>
</html>

