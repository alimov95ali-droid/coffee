<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreValidateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           /* "name"=>"required",
            "email"=>"required",
            "number"=>"required",
            "grup"=>"required",
            "son"=>"required",
            "image"=>"mimes:png, jpg"*/
        ];
    }
    public function messages(){
        return[
          "name.required"=>"name ustunini toldiring",
          "email.required"=>"email ustunini toldiring",
          "number.required"=>"number ustunini toldiring",
          "grup.required"=>"grup ustunini toldiring",
          "son.required"=>"son ustunini toldiring",
        ];
    }
}
