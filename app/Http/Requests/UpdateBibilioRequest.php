<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateBibilioRequest extends FormRequest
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
            'BookId' => 'required|integer|exists:biblio,biblio_id',
            'ISBN' => 'required|string|min:1|max:255',
            'BookName' => 'required|string|max:255|min:1',
            'AuthorName' => 'nullable|min:1|max:255|',
            'PublisherName' => 'required|string|max:255|min:1',
            'PublishYear' => 'required|integer|digits:4|min:1000|max:' . date('Y'),
            'Thumbnail' => 'nullable',
            'CategoryId' => 'required|integer|exists:mst_gmd,gmd_id',
            'Notes' => 'nullable|string|max:255'
        ];
    }

    public function messages()
    {
        return [
            'BookId.required' => 'Vui lòng nhập ID sách.',
            'BookId.integer' => 'ID sách phải là một số nguyên.',
            'BookId.exists' => 'ID sách không tồn tại trong hệ thống.',

            'ISBN.required' => 'Vui lòng nhập mã ISBN.',
            'ISBN.string' => 'Mã ISBN phải là chuỗi ký tự.',
            'ISBN.min' => 'Mã ISBN phải có ít nhất 1 ký tự.',
            'ISBN.max' => 'Mã ISBN không được vượt quá 255 ký tự.',

            'BookName.required' => 'Vui lòng nhập tên sách.',
            'BookName.string' => 'Tên sách phải là chuỗi ký tự.',
            'BookName.max' => 'Tên sách không được vượt quá 255 ký tự.',
            'BookName.min' => 'Tên sách phải có ít nhất 1 ký tự.',

            'AuthorName.nullable' => 'Tên tác giả có thể để trống.',
            'AuthorName.min' => 'Tên tác giả phải có ít nhất 1 ký tự.',
            'AuthorName.max' => 'Tên tác giả không được vượt quá 255 ký tự.',

            'PublisherName.required' => 'Vui lòng nhập tên nhà xuất bản.',
            'PublisherName.string' => 'Tên nhà xuất bản phải là chuỗi ký tự.',
            'PublisherName.max' => 'Tên nhà xuất bản không được vượt quá 255 ký tự.',
            'PublisherName.min' => 'Tên nhà xuất bản phải có ít nhất 1 ký tự.',

            'PublishYear.required' => 'Vui lòng nhập năm xuất bản.',
            'PublishYear.integer' => 'Năm xuất bản phải là một số nguyên.',
            'PublishYear.digits' => 'Năm xuất bản phải có 4 chữ số.',
            'PublishYear.min' => 'Năm xuất bản không hợp lệ.',
            'PublishYear.max' => 'Năm xuất bản không được lớn hơn năm hiện tại.',

            // 'Thumbnail.required' => 'Vui lòng tải lên ảnh bìa.',

            'CategoryId.required' => 'Vui lòng nhập ID danh mục.',
            'CategoryId.integer' => 'ID danh mục phải là một số nguyên.',
            'CategoryId.exists' => 'ID danh mục không tồn tại trong hệ thống.',

            'Notes.nullable' => 'Ghi chú có thể để trống.',
            'Notes.string' => 'Ghi chú phải là chuỗi ký tự.',
            'Notes.max' => 'Ghi chú không được vượt quá 255 ký tự.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
