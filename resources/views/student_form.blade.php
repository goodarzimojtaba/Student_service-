<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پیشخوان الکترونیک </title>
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
        <h2 style="font-family:Vazir">پیشخوان خدمات الکترونیک دانش آموز</h2>
        <h4 style="font-family:Vazir">هنرستان شهید یارجانی</h4>
        <h5 style="font-family:Vazir">صفر های ابتدای کد ملی را وارد نکنید</h5>

        @if($errors->any())
        @foreach($errors->all() as $error)
        <label style="font-family:Vazir">{{$error}}</label>
@endforeach
@endif
        <form method="POST" action="{{route('auth_stu')}}">
          @csrf
            <label style="font-family:Vazir;text-align:center;">کد ملی</label>
            <input type="number" name="code_melli" autocomplete="off" maxlength="12" style="font-family:Vazir;text-align:center;" value="{{old('code_melli')}}" placeholder="کد ملی خود را وارد کنید" required>
            <button style="font-family:Vazir" type="submit" name="submit" class="signup-btn">بررسی اطلاعات</button>
        <p style="font-family:Vazir;color:red;text-align:center;">کد ملی خود را بدون 0 در ابتدای آن وارد کنید</p>
        </form>
    </div>
</body>
</html>
