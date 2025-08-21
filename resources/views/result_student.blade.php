<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت درخواست </title>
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
        <h3 style="font-family:Vazir;color:green;">اطلاعات شما </h3>

@foreach($errors->all() as $error)
    <label style="font-family:Vazir; text-align: center; display: block;">{{$error}}</label>
@endforeach

<form method="POST" action="{{ route('select_request') }}">
    @csrf

    <label style="font-family:Vazir; text-align: center; display: block;">نام و نام خانوادگی</label>
    <div class="password-container">
        <input type="text" name="fullname" value="{{ $vorod_student->fullname }}" readonly style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>

    <label style="font-family:Vazir; text-align: center; display: block;">کدملی </label>
    <div class="password-container">
        <input type="text" name="code_melli" value="{{ $vorod_student->code_melli }}" readonly style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>

     <label style="font-family:Vazir; text-align: center; display: block;">نام پدر </label>
    <div class="password-container">
        <input type="text" name="father_name" value="{{ $vorod_student->father_name }}" readonly style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>

      <label style="font-family:Vazir; text-align: center; display: block;">تاریخ تولد </label>
    <div class="password-container">
        <input type="text" name="birth_date" value="{{ $vorod_student->birth_date }}" readonly style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>

       <label style="font-family:Vazir; text-align: center; display: block;">پایه و رشته </label>
    <div class="password-container">
        <input type="text" name="paye_reshte" value="{{ $vorod_student->paye_reshte }}"  style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>



    <label style="font-family:Vazir; text-align: center; display: block;">شماره موبایل </label>
    <div class="password-container">
        <input type="number" name="mobile" maxlength="11"  style="font-family:Vazir; text-align: center; font-weight: bold;">
    </div>

    
 
    <div style="margin-top: 20px;"></div>
    <button type="submit" class="signup-btn" style="font-family:Vazir;">مرحله ی بعد </button>
</form>

    </div>
</body>
</html>
