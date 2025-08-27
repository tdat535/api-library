<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreBiblioRequest extends FormRequest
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
            'ISBN' => 'nullable|string|min:1|max:255|unique:biblio,isbn_issn',
            'BookName' => 'required|string|max:255|min:1',
            'AuthorName' => 'nullable|min:1|max:255|',
            'PublisherName' => 'required|string|max:255|min:1',
            'PublishYear' => 'nullable|integer|digits:4|min:1000|max:' . date('Y'),
            'Thumbnail' => 'nullable|image',
            'CategoryId' => 'nullable|integer|exists:mst_gmd,gmd_id',
            'Notes' => 'nullable|string|max:255',
            'Files' => 'nullable',
            'Files.*' => 'required|file|mimes:pdf,epub'
        ];
    }

    public function messages()
    {
        return [
            'ISBN.nullable' => 'Mã ISBN có thể để trống.',
            'ISBN.string' => 'Mã ISBN phải là chuỗi ký tự.',
            'ISBN.min' => 'Mã ISBN phải có ít nhất 1 ký tự.',
            'ISBN.max' => 'Mã ISBN không được vượt quá 255 ký tự.',
            'ISBN.unique' => 'Mã ISBN đã tồn tại. Vui lòng nhập mã khác.',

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

            'PublishYear.nullable' => 'Năm xuất bản có thể để trống.',
            'PublishYear.integer' => 'Năm xuất bản phải là một số nguyên.',
            'PublishYear.digits' => 'Năm xuất bản phải có 4 chữ số.',
            'PublishYear.min' => 'Năm xuất bản không được nhỏ hơn 1000.',
            'PublishYear.max' => 'Năm xuất bản không được lớn hơn năm hiện tại.',

            'Thumbnail.nullable' => 'Hình thu nhỏ có thể để trống.',
            'Thumbnail.image' => 'Tệp hình thu nhỏ phải là một hình ảnh.',

            'CategoryId.required' => 'Vui lòng chọn danh mục.',
            'CategoryId.integer' => 'Danh mục phải là một số nguyên.',
            'CategoryId.exists' => 'Danh mục không tồn tại trong hệ thống.',

            'Notes.nullable' => 'Ghi chú có thể để trống.',
            'Notes.string' => 'Ghi chú phải là chuỗi ký tự.',
            'Notes.max' => 'Ghi chú không được vượt quá 255 ký tự.',

            'Files.nullable' => 'Tệp có thể để trống.',

            'Files.*.required' => 'Vui lòng tải lên tệp.',
            'Files.*.file' => 'Tệp phải là một tệp hợp lệ.',
            'Files.*.mimes' => 'Tệp phải có định dạng: pdf, epub.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
