<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>انتخاب درخواست</title>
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

            <h2 style="font-family:Vazir;color:green">درخواست خود را انتخاب کنید</h2>
                        <br>       
                        <form method="POST" action="{{ route ('handle_payment') }}">
                            @csrf
             <label style="font-family:Vazir; text-align: center; display: block;">انتخاب درخواست</label>
             <select  name="darkhast" style="font-family:Vazir; text-align: center; display: block;width: 300px;">
                <option style="font-family:Vazir; text-align: center; display: block;width: 300px;" value="معرفی نامه ثبت احوال">معرفی نامه ثبت احوال</option>
                <option style="font-family:Vazir; text-align: center; display: block;width: 300px;" value="معرفی نامه گواهینامه موتورسیکلت یا خودرو">معرفی نامه گواهینامه موتورسکلت یا خودرو</option>
                <option style="font-family:Vazir; text-align: center; display: block;width: 300px;" value="معرفی نامه به مراکز دولتی یا شرکت ها">معرفی نامه به مراکز دولتی یا شرکت ها </option>
                <option style="font-family:Vazir; text-align: center; display: block;width: 300px;" value="معرفی نامه خروج از کشور">معرفی نامه خروج از کشور</option>
        </select>
        <br>
        <h4 style="font-family:Vazir;color:red;text-align:center;">هزینه صدور</h4>
  <p style="font-family:Vazir;">هزینه صدور معرفی نامه برای  شما با کد ملی</p>
    <p  style="font-family:Vazir;">{{$vorod_student->code_melli}}</p>
    <br>
    <p style="font-family:Vazir;">مبلغ 78500 تومان می باشد</p>

<br>

                <button style="font-family:Vazir" type="submit"  name="pay_type" value="online" class="signup-btn">پرداخت اینترنتی -آنلاین</button>
        <br>
          
                <button style="font-family:Vazir" type="submit" name="pay_type" value= "pos" class="signup-btn">پرداخت از کارتخوان </button>
        </form>

    </div>
</body>
</html>

