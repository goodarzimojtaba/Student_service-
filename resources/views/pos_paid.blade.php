<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عملیات موفق </title>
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
 

            <h3 style="font-family:Vazir;color:green;">عملیات موفق</3>
            <br>
             <h3 style="font-family:Vazir;color:green;">{{$payment->darkhast}}</h3>
            <h3 style="font-family:Vazir;">به نام</h3>
            <h3 style="font-family:Vazir;color:green;">{{$vorod_student->fullname}}</h3>
            <h3 style="font-family:Vazir;">با موفقیت صادر شد</h3>
            <p style="font-family:Vazir;">لطفا چاپ معرفی نامه ی خود را از مدرسه دریافت نمایید</p>
            <p style="font-family:Vazir;color:red;">در نظر داشته باشید اعتبار معرفی نامه صادر شده 3 روز کاری می باشد</p>
                        <br> 
                        <form method="POST" action="{{route('log_out')}}">   
                            @csrf
        <button style="font-family:Vazir" type="submit" name="submit" class="signup-btn">متوجه شدم </button>
        </form>
        <br>

      


    </div>
</body>
</html>

