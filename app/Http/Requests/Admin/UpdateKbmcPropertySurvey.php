<?php

namespace App\Http\Requests\Admin;

use App\Models\KbmcPropertySurvey;
use Illuminate\Foundation\Http\FormRequest;

class UpdateKbmcPropertySurvey extends FormRequest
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
    $id = $this->route('id');
    $surveyproperty = KbmcPropertySurvey::find($id);

    $imageFields = [
        'pic_one',
        'pic_two',
        'pic_three',
        'pic_four',
        'other_doc',
        'property_layout',
        'survey_no_doc',
        'seven_tewelve',
        'tdr_documents',
        'conversion_deed',
        'oc_cc_doc'
    ];

    // --- Draft Mode ---
    if ($this->input('action') === 'draft') {
        $rules = [
            'malmata_types' => 'nullable',
            'ward' => 'nullable',
            'address' => 'nullable',
            'survey_no' => 'required',
            'group_no'  => 'required',
            'part_no'   => 'required',
            'length'    => 'nullable|numeric',
            'breadth'   => 'nullable|numeric',
            'longitude' => 'nullable',
            'lattitude' => 'nullable',
            'reservation_num'=>'nullable'
        ];

        foreach ($imageFields as $field) {
            $rules[$field] = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048';
        }

        return $rules;
    }

    // --- Submit Mode ---
    $rules = [
        'malmata_types' => 'required',
        'ward' => 'required',
        'address' => 'required',
        'survey_no' => 'required',
        'group_no'  => 'required',
        'part_no'   => 'required',
        'length'    => 'required|numeric',
        'breadth'   => 'required|numeric',
        'longitude' => 'required',
        'lattitude' => 'required',
        'user'      => 'required',
        'present_condition' => 'required',
        'is_it_in_use'      => 'required',
        'is_it_rented'      => 'required',
        'rented_has_been_fixed' => 'required',
    ];

    foreach ($imageFields as $field) {
        if ($surveyproperty && $surveyproperty->$field) {
            // Already exists → not required
            $rules[$field] = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048';
        } else {
            // Only required if NOT uploaded in DB and NOT uploaded now
            $rules[$field] = 'sometimes|required|file|mimes:jpg,jpeg,png,pdf|max:2048';
        }
    }

    return $rules;
}

}





