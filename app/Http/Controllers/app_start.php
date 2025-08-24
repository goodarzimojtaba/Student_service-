<?php

namespace App\Http\Controllers;
use Shetabit\Multipay\Invoice;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Payment\Facade\Payment as ShetabitPayment;
use App\Http\Requests\validation;
use App\Http\Requests\validate_student;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Payment_stu;
use App\Models\Student;
use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
class app_start extends Controller
{
 public function auth_front(){
        return view('login');
    }

 public function authority(Validation $request)
{
    $controll = $request->validated();
    
    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('ZIBAL_API_KEY'),
        'Content-Type' => 'application/json'
    ])->post('https://api.zibal.ir/v1/facility/nationalIdentityInquiry/', $controll);

    // ذخیره کامل پاسخ برای بررسی
    \Log::channel('zibal')->info('Full API Response:', [
        'status' => $response->status(),
        'headers' => $response->headers(),
        'body' => $response->body()
    ]);

    if ($response->successful()) {
        $data = $response->json(['data']);
    return view('result', compact('data'));
    }
}
public function login_student(){
    return view('student_form');
}
public function status(){
    return view('status');
}
public function send_data(Request $request){
   $user= User::Create([
'firstName'=>$request->firstName,
'lastName'=>$request->lastName,
'fatherName'=>$request->fatherName,
'nationalCode'=>$request->nationalCode,
'mobile'=>$request->mobile,
'reshte'=>$request->reshte,
'darkhast'=>$request->darkhast,
    ]);
$user->refresh();
Auth::Login($user);
return view('Create_request',compact('user'));
}
public function auth_stu(validate_student $request){
$check_code_melli= $request->validated();
$vorod_student=Student::where('code_melli',$request->code_melli)->first();
if($vorod_student){
    Auth::login($vorod_student);
    return view('result_student',compact('vorod_student'));
}
}
public function select_request (request $request){
student::where('id',auth()->id())->update([
    'mobile'=>$request->mobile
]);
$vorod_student=Auth::user();
         $payment = Payment_stu::firstOrCreate(
        ['student_id' => $vorod_student->id, 'status' => 'pending'],
        ['price' => $vorod_student->price],
        ['darkhast' => $vorod_student->darkhast]
    );
return view('request_student',compact('vorod_student','payment'));
}
public function start_pay(Request $request, Payment_stu $payment){
$vorod_student=Auth::user();
 $payment=Payment_stu::create([
  'student_id'=>$vorod_student->id,
  'price'=>$vorod_student->price,
  'darkhast'=>$request->darkhast,
  'status'=>'pending',  
 ]) ;
 $invoice= (new invoice)->amount($payment->price);
    return ShetabitPayment::via('zarinpal')
    ->callbackurl(route('callback_pay'))
    ->purchase($invoice, function($driver,$transactionId) use($payment){
        $payment->transaction_id= $transactionId;
        $payment->save();
        })
        ->pay()
        ->render();
}
public function callback(request $request){
     // 1. چک کردن وضعیت پرداخت
    if ($request->input('Status') !== 'OK') {
        return redirect('/fault');
    }

    // 2. پیدا کردن رکورد پرداخت بر اساس Authority
    $payment = Payment_stu::where('transaction_id', $request->input('Authority'))->first();

    if (!$payment) {
        return redirect('/fault');
    }

    try {
        // 3. تایید پرداخت با استفاده از مبلغ و تراکنش آی‌دی
        ShetabitPayment::amount($payment->price)
                       ->transactionId($request->input('Authority'))
                       ->verify();

        // 4. اگر تایید شد وضعیت پرداخت را به موفق تغییر دهید
        $payment->status = 'paid';
        $payment->save();

        return redirect('/paid');
    } catch (InvalidPaymentException $e) {
        return redirect('/paid');
    }
}
public function fault(payment_stu $payment){
    $vorod_student=Auth::user();
 $payment=Payment_stu::create([
  'student_id'=>$vorod_student->id,
  'price'=>$vorod_student->price,
  'status'=>'pending',  
 ]) ;
    return view('fault',compact('payment'));
}

public function log_out(Request $request){
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
return view('student_form');
}
public function pos_pay(request $request){
    $vorod_student=Auth::user();
    return view('pos_pay',compact('vorod_student'));
}
public function handle_payment(request $request){
    $darkhast=$request->input('darkhast');
    if($request->pay_type === 'online'){
        $vorod_student=Auth::user();
      session(['darkhast'=>$darkhast]);
         $payment=Payment_stu::create([
  'student_id'=>$vorod_student->id,
  'price'=>$vorod_student->price,
  'darkhast'=>$request->darkhast,
  'status'=>'pending',  
 ]) ;
 return redirect()->route('start_pay',['payment'=>$payment->id]);
    }
    elseif($request->pay_type==='pos'){
        session(['darkhast'=>$darkhast]);
      return redirect()->route('pos_pay');
    }
}
public function paid(request $request){
        $darkhast = session('darkhast');
$vorod_student=Auth::user()->load('payment');
     $payment=Payment_stu::create([
  'student_id'=>$vorod_student->id,
  'price'=>$vorod_student->price,
  'darkhast'=>$darkhast,
  'transaction_id'=>$request->transaction_id,
  'status'=>'paid',
     ]);
return view('paid',compact('vorod_student','payment'));
}
public function pos_paid(request $request){
        $darkhast = session('darkhast');
    $vorod_student=auth::user()->load('payment');
      $payment=Payment_stu::create([
  'student_id'=>$vorod_student->id,
  'price'=>$vorod_student->price,
  'darkhast'=>$darkhast,
  'transaction_id'=>$request->transaction_id,
  'status'=>'paid',  
 ]) ;
     session()->forget('darkhast');
     $vorod_student->load('payment');
     return view('pos_paid',[
        'vorod_student'=>$vorod_student,
        'payment'=>$payment
     ]);
}
public function manager(){
    $vorod_student=Auth::user();
    if($vorod_student && $vorod_student->id = 285){
$send_data = Student::with(['payment' => fn($q) => $q->where('status', 'paid')])
    ->whereHas('payment', fn($q) => $q->where('status', 'paid'))
    ->get();
    return view('manager',compact('send_data'));
    }
}
}

