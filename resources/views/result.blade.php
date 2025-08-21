<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت کارآموزی </title>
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
        <h3 style="font-family:Vazir;color:green;">اطلاعات دریافتی ثبت احوال </h3>

@foreach($errors->all() as $error)
    <label style="font-family:Vazir; text-align: center; display: block;">{{$error}}</label>
@endforeach

<form method="POST" action="{{ route('send_data') }}">
    @csrf

    <label style="font-family:Vazir; text-align: center; display: block;">نام </label>
    <div class="password-container">
        <input type="text" name="firstName" value="{{ $data['firstName'] }}" readonly style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>

    <label style="font-family:Vazir; text-align: center; display: block;">نام خانوادگی</label>
    <div class="password-container">
        <input type="text" name="lastName" value="{{ $data['lastName'] }}" readonly style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>

    <label style="font-family:Vazir; text-align: center; display: block;">کد ملی</label>
    <div class="password-container">
        <input type="text" name="nationalCode" value="{{ $data['nationalCode'] }}" readonly style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>

    <label style="font-family:Vazir; text-align: center; display: block;">نام پدر</label>
    <div class="password-container">
        <input type="text" name="fatherName" value="{{ $data['fatherName'] }}" readonly style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>

    <label style="font-family:Vazir; text-align: center; display: block;">رشته تحصیلی</label>
    <div class="password-container">
        <input type="text" name="reshte" placeholder="مثال: الکتروتکنیک "  style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>


          <label style="font-family:Vazir; text-align: center; display: block;">شماره موبایل</label>
    <div class="password-container">
        <input type="number" name="mobile"   style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>


               <label style="font-family:Vazir; text-align: center; display: block;width=300px;">درخواست خود را انتخاب کنید</label>
    <div class="password-container">
        <select name="darkhast" style="font-family:Vazir; text-align: center; display: block;width: 300px;">
            <option style="font-family:Vazir; text-align: center; display: block;width=300px;">خدمت وظیفه عمومی</option>
             <option style="font-family:Vazir; text-align: center; display: block;width=300px;">صدور دپیلم با استعلام الکترونیک </option>
              <option style="font-family:Vazir; text-align: center; display: block;width=300px;">صدور المثنی گواهی موقت </option>
               <option style="font-family:Vazir; text-align: center; display: block;width=300px;">صدور المثنی آخرین سابقه تحصیلی</option>
                <option style="font-family:Vazir; text-align: center; display: block;width=300px;">صدور گواهی معادل آموزش </option>
        </select>


    <div style="margin-top: 20px;"></div>
    <button type="submit" class="signup-btn" style="font-family:Vazir;">بررسی اطلاعات</button>
</form>

    </div>
</body>
</html>
