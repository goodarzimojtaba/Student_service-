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
        <h2 style="font-family:Vazir;">وزارت آموزش و پرورش </h2>
                <h4 style="font-family:Vazir;">هنرستان شهید یارجانی</h4>
                <br>
        <h4 style="font-family:Vazir;">دانش آموزان سالهای گذشته </h4>

        <br>
        @if($errors->any())
        @foreach($errors->all() as $error)
        <label style="font-family:IRANSans">{{$error}}</label>
@endforeach
@endif
        <form method="POST" action="{{route('authority')}}">
            @csrf
            <label style="font-family:Vazir;text-align:center;">کد ملی</label>
            <input type="number" name="nationalCode" autocomplete="off" maxlength="12" style="font-family:Vazir;text-align:center;" value="{{old('nationalCode')}}" placeholder="کد ملی" required>
            
            <label style="font-family:Vazir;text-align:center;" >تاریخ تولد</label>
            <label style="font-family:Vazir;text-align:center;color:red;" >تاریخ تولد خود را با ممیز وارد کنید مثال: 1372/01/12</label>

            <div class="password-container">
                <input type="text" name="birthDate" autocomplete="off"  style="font-family:Vazir;text-align:center;" value="{{old('birthDate')}}" placeholder="مثال: 860112 " required>
                <i class="fas fa-eye-slash"></i>
            </div>


            <button style="font-family:Vazir" type="submit" name="submit" class="signup-btn">استعلام ثبت احوال</button>
    

        </form>
    </div>
</body>
</html>
