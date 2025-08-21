<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استعلام اطلاعات </title>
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
        <h2 style="font-family:Vazir;color:red;">وضعیت خود را مشخص نمایید</h2>
        <br>
        @if($errors->any())
        @foreach($errors->all() as $error)
        <label style="font-family:Vazir">{{$error}}</label>
@endforeach
@endif
        <form  method="GET" action="{{route('login_student')}}">
            <button style="font-family:Vazir" type="submit" name="student_active" class="signup-btn">امسال دانش آموز هستم</button>
        </form>
            <br>
            <form method="GET" action="{{route('auth')}}">
            <button style="font-family:Vazir" type="submit" name="student" class="signup-btn">دانش آموز سال های گذشته بودم</button>
        </form>


    </div>
</body>
</html>
