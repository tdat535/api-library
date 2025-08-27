<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateLoanDueDateRequest extends FormRequest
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
            'LoanId' => 'required|integer|min:1|exists:loan,loan_id',
            'NewDueDate' => 'required|date|date_format:Y-m-d|after_or_equal:today'
        ];
    }

    public function messages()
    {
        return [
            'LoanId.required' => 'Vui lòng nhập ID phiếu mượn.',
            'LoanId.integer' => 'ID phiếu mượn phải là một số nguyên.',
            'LoanId.min' => 'ID phiếu mượn phải lớn hơn hoặc bằng 1.',
            'LoanId.exists' => 'ID phiếu mượn không tồn tại trong hệ thống.',

            'NewDueDate.required' => 'Vui lòng nhập ngày hết hạn mới.',
            'NewDueDate.date' => 'Ngày hết hạn mới phải là một ngày hợp lệ.',
            'NewDueDate.date_format' => 'Ngày hết hạn mới phải có định dạng Y-m-d.',
            'NewDueDate.after_or_equal' => 'Ngày hết hạn mới phải là ngày hôm nay hoặc sau đó.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
