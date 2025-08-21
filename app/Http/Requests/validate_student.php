<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class validate_student extends FormRequest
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
           'code_melli'=>['required'],
        ];
    }
    public function messages(){
        return[
            'code_melli.required'=>'کد ملی خود را وارد نمایید',
        ];
    }
}
