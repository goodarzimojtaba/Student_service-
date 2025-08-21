<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class validation extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true ;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nationalCode'=>['required','digits:10','numeric'],
            'birthDate'=>['required'],
        ];
    }
    public function messages(){
        return[
            'nationalCode.required'=>'وارد کردن کد ملی اجباری است',
            'nationalCode.digits'=>'کد ملی باید 10 رقم باشد',
            'nationalCode.numeric'=>'با کیبورد عددی تایپ کنید',
            'birthDate.required'=>'وارد کردن تاریخ تولد اجباری است',
        ];
    }
}
