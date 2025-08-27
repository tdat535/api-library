<?php

namespace App\Http\Requests;

use App\Services\OaiPmhService;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class OAIGetRecordRequest extends FormRequest
{
    protected $oaiPmhService;

    public function __construct(OaiPmhService $oaiPmhService)
    {
        parent::__construct();
        $this->oaiPmhService = $oaiPmhService;
    }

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
            'identifier' => [
                'required',
                'string',
                'regex:/^oai:[a-z0-9\-\.]+:[a-zA-Z0-9\-]+$/'
            ],
            'metadataPrefix' => [
                'required',
                'in:oai_dc', 
            ],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->all();

        foreach ($validator->errors()->all() as $message) {
            throw new HttpResponseException($this->oaiPmhService->errorOAIResponse($message, 'badArgument'));
        }
        
    }

}
