<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پرداخت کارتخوان</title>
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
            <h4 style="font-family:Vazir;">لطفا مبلغ </h3>
            <h3 style="font-family:Vazir;color:green;">{{$vorod_student->price}}</h3>
            <h3 style="font-family:Vazir;color:green;">تومان</h3>
            <h4 style="font-family:Vazir;">از طریق دستگاه کارتخوان پرداخت نمایید</h4>
            <h4 style="font-family:Vazir;">و شماره ارجاع را در کادر زیر وارد نمایید</h4>
            <br>
            <form method="POST" action="{{route('pos_paid')}}">
                @csrf
      <label style="font-family:Vazir; text-align: center; display: block;"> شماره ارجاع</label>
       <div class="password-container">
        <input type="number" name="transaction_id"  style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>
                 
                         
                         
        <button style="font-family:Vazir" type="submit" name="submit" class="signup-btn">ثبت اطلاعات </button>
        </form>
        <br>

      


    </div>
</body>
</html>

