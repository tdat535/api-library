<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreMultipleBiblioRequest extends FormRequest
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
            'Items' => 'required|array',
            'Items.*.ISBN' => 'nullable|string|min:1|max:255|unique:biblio,isbn_issn|distinct',
            'Items.*.BookName' => 'required|string|max:255|min:1',
            'Items.*.AuthorName' => 'nullable|min:1|max:255|',
            'Items.*.PublisherName' => 'required|string|max:255|min:1',
            'Items.*.PublishYear' => 'nullable|integer|digits:4|min:1000|max:' . date('Y'),
            'Items.*.Thumbnail' => 'nullable|image',
            'Items.*.CategoryId' => 'required|integer|exists:mst_gmd,gmd_id',
            'Items.*.Notes' => 'nullable|string|max:255',
            // 'Items.*.Barcodes' => 'required|array',
            'Items.*.Data' => 'required|array',
            "Items.*.Data.Barcodes" => 'required|array',
            "Items.*.Data.Barcodes.*" => 'required|string|unique:item,item_code|distinct',
            "Items.*.Data.Locations" => 'required|array',
            "Items.*.Data.Locations.*" => 'required|string|exists:mst_location,location_name',
        ];
    }

    public function messages()
    {
        return [
            'Items.required' => 'Vui lòng nhập danh sách items.',
            'Items.array' => 'Danh sách items phải là một mảng.',

            'Items.*.ISBN.nullable' => 'Mã ISBN có thể để trống.',
            'Items.*.ISBN.string' => 'Mã ISBN phải là chuỗi ký tự.',
            'Items.*.ISBN.min' => 'Mã ISBN phải có ít nhất 1 ký tự.',
            'Items.*.ISBN.max' => 'Mã ISBN không được vượt quá 255 ký tự.',
            'Items.*.ISBN.unique' => 'Mã ISBN đã tồn tại. Vui lòng nhập mã khác.',
            'Items.*.ISBN.distinct' => 'Mã ISBN phải là duy nhất.',

            'Items.*.BookName.required' => 'Vui lòng nhập tên sách.',
            'Items.*.BookName.string' => 'Tên sách phải là chuỗi ký tự.',
            'Items.*.BookName.max' => 'Tên sách không được vượt quá 255 ký tự.',
            'Items.*.BookName.min' => 'Tên sách phải có ít nhất 1 ký tự.',

            'Items.*.AuthorName.nullable' => 'Tên tác giả có thể để trống.',
            'Items.*.AuthorName.min' => 'Tên tác giả phải có ít nhất 1 ký tự.',
            'Items.*.AuthorName.max' => 'Tên tác giả không được vượt quá 255 ký tự.',

            'Items.*.PublisherName.required' => 'Vui lòng nhập tên nhà xuất bản.',
            'Items.*.PublisherName.string' => 'Tên nhà xuất bản phải là chuỗi ký tự.',
            'Items.*.PublisherName.max' => 'Tên nhà xuất bản không được vượt quá 255 ký tự.',
            'Items.*.PublisherName.min' => 'Tên nhà xuất bản phải có ít nhất 1 ký tự.',

            'Items.*.PublishYear.nullable' => 'Năm xuất bản có thể để trống.',
            'Items.*.PublishYear.integer' => 'Năm xuất bản phải là một số nguyên.',
            'Items.*.PublishYear.digits' => 'Năm xuất bản phải có 4 chữ số.',
            'Items.*.PublishYear.min' => 'Năm xuất bản không hợp lệ.',
            'Items.*.PublishYear.max' => 'Năm xuất bản không được lớn hơn năm hiện tại.',

            'Items.*.Thumbnail.nullable' => 'Ảnh bìa có thể để trống.',
            'Items.*.Thumbnail.image' => 'Ảnh bìa phải là một hình ảnh hợp lệ.',

            'Items.*.CategoryId.required' => 'Vui lòng nhập ID danh mục.',
            'Items.*.CategoryId.integer' => 'ID danh mục phải là một số nguyên.',
            'Items.*.CategoryId.exists' => 'ID danh mục không tồn tại trong hệ thống.',

            'Items.*.Notes.nullable' => 'Ghi chú có thể để trống.',
            'Items.*.Notes.string' => 'Ghi chú phải là chuỗi ký tự.',
            'Items.*.Notes.max' => 'Ghi chú không được vượt quá 255 ký tự.',

            'Items.*.Data.required' => 'Dữ liệu không được để trống.',
            'Items.*.Data.array' => 'Dữ liệu phải là một mảng.',

            'Items.*.Data.Barcodes.required' => 'Vui lòng nhập danh sách Barcode.',
            'Items.*.Data.Barcodes.array' => 'Danh sách Barcode phải là một mảng.',

            'Items.*.Data.Barcodes.*.required' => 'Vui lòng nhập Barcode.',
            'Items.*.Data.Barcodes.*.string' => 'Barcode phải là chuỗi ký tự.',
            'Items.*.Data.Barcodes.*.unique' => 'Barcode đã tồn tại. Vui lòng nhập mã khác.',
            'Items.*.Data.Barcodes.*.distinct' => 'Barcode phải là duy nhất.',

            'Items.*.Data.Locations.required' => 'Vui lòng nhập danh sách địa điểm.',
            'Items.*.Data.Locations.array' => 'Danh sách địa điểm phải là một mảng.',

            'Items.*.Data.Locations.*.required' => 'Vui lòng nhập tên địa điểm.',
            'Items.*.Data.Locations.*.string' => 'Tên địa điểm phải là chuỗi ký tự.',
            'Items.*.Data.Locations.*.exists' => 'Tên địa điểm không tồn tại trong hệ thống.',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
