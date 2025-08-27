<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LockLocationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'LocationId' => 'required|integer|exists:mst_location,location_id'
        ];
    }

    public function messages()
    {
        return [
            'LocationId.required' => 'Vui lòng nhập ID địa điểm.',
            'LocationId.integer' => 'ID địa điểm phải là một số nguyên.',
            'LocationId.exists' => 'ID địa điểm không tồn tại trong hệ thống.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
