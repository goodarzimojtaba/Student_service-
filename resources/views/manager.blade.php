
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Table V02</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->
	<link rel="icon" type="image/png" href="https://colorlib.com/etc/tb/Table_Responsive_v2/images/icons/favicon.ico"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="https://colorlib.com/etc/tb/Table_Responsive_v2/vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="https://colorlib.com/etc/tb/Table_Responsive_v2/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="https://colorlib.com/etc/tb/Table_Responsive_v2/vendor/animate/animate.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="https://colorlib.com/etc/tb/Table_Responsive_v2/vendor/select2/select2.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="https://colorlib.com/etc/tb/Table_Responsive_v2/vendor/perfect-scrollbar/perfect-scrollbar.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="http://colorlib.com/etc/tb/Table_Responsive_v2/css/util.css">
	<link rel="stylesheet" type="text/css" href="https://colorlib.com/etc/tb/Table_Responsive_v2/css/main.css">
<!--===============================================================================================-->
<meta name="robots" content="noindex, follow">
</head>
<body>

	<div class="limiter">
		<div class="container-table100">
			<div class="wrap-table100">
					<div class="table">
 <style>
            @font-face {
                font-family: "Vazir";
                src: url("https://yarjani19.com/fonts/IRANSans.ttf")format("Truetype");
                src: url("https://yarjani19.com/fonts/IRANSans.woff")format("woff");
                src: url("https://yarjani19.com/fonts/IRANSans.woff2")format("woff2");
            }
            </style>
						<div class="row header">
							<div class="cell" style="font-family:Vazir;">
								نام و نام خانوادگی
							</div>
							<div class="cell" style="font-family:Vazir;">
								کد ملی 
							</div>
							<div class="cell" style="font-family:Vazir;">
								پایه و رشته 
							</div>
							<div class="cell" style="font-family:Vazir;">
								درخواست ثبت شده 
							</div>
                            	<div class="cell" style="font-family:Vazir;">
								پرداخت شده
							</div>
						</div>
@foreach($send_data as $send_data)
						<div class="row">
							<div class="cell" data-title="Full Name" style="font-family:Vazir;">
								{{$send_data->fullname}}
							</div>
							<div class="cell" data-title="Age" style="font-family:Vazir;">
								{{$send_data->code_melli}}
							</div>
							<div class="cell" data-title="Job Title" style="font-family:Vazir;">
								{{$send_data->paye_reshte}}
							</div>
                            @endforeach
                            @foreach($send_data->payment as $payment)
							<div class="cell" data-title="Location" style="font-family:Vazir;">
								{{$payment->darkhast}}
							</div>
                            <div class="cell" data-title="amount" style="font-family:Vazir;">
								{{$payment->price}} تومان
							</div>
                       @endforeach
						</div>
					</div>

					</div>
			</div>
		</div>
	</div>




<!--===============================================================================================-->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>
	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-23581568-13"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());

	  gtag('config', 'UA-23581568-13');
	</script>

</body>
</html>
