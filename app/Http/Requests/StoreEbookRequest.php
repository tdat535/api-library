<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreEbookRequest extends FormRequest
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
            'CategoryId' => 'required|integer|exists:mst_gmd,gmd_id',
            'Notes' => 'nullable|string|max:255',
            'Files' => 'required',
            'Files.*' => 'required|file|mimes:pdf,epub'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
