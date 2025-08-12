<?php

namespace App\Http\Requests\Admin;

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
    // Base rules (for draft mode)
    $rules = [
        'malmata_types' => 'nullable',
        'ward' => 'nullable',
        'address' => 'nullable',
        'survey_no' => ['nullable', 'regex:/^[\dA-Za-z]+(\/[\dA-Za-z]+)?$/'],
        'group_no' => ['nullable', 'regex:/^[A-Za-z0-9]+$/'],
        'part_no' => ['nullable', 'regex:/^[A-Za-z0-9]+$/'],
        'compound_wall' => 'nullable',
        'is_eligible_to_admission' => 'nullable',
        'area' => 'nullable',
        'type_of_property_transfer' => 'nullable',
        'construction_year' => 'nullable',
        'geo_location' => 'nullable',
        'other_information' => 'nullable',
        'property_layout' => 'nullable',
        'survey_no_doc' => 'nullable',
        'seven_tewelve' => 'nullable',
        'pic_one' => 'nullable',
        'pic_two' => 'nullable',
        'pic_three' => 'nullable',
        'pic_four' => 'nullable',
        'other_doc' => 'nullable',
        'oc_cc_doc' => 'nullable',
        'conversion_deed' => 'nullable',
        'tdr_documents' => 'nullable',
        'estimates' => 'nullable',
        'techinal_section' => 'nullable',
        'administrative_approval' => 'nullable',
        'final_bill' => 'nullable',
        'sub_malmata' => 'nullable|required_if:malmata_types,उद्यान,शौचालय,शाळा',
        'length' => 'nullable|numeric',
        'breadth' => 'nullable|numeric',
        'longitude' => 'nullable',
        'lattitude' => 'nullable',
        'user' => 'nullable',
        'present_condition' => 'nullable',
        'is_it_in_use' => 'nullable',
        'is_it_rented' => 'nullable',
    ];

    // If "submit" mode → all fields required
    if ($this->input('action') === 'submit') {
        foreach ($rules as $field => $rule) {
            // For file fields, add file validations
            if (in_array($field, [
                'property_layout',
                'survey_no_doc',
                'seven_tewelve',
                'pic_one',
                'pic_two',
                'pic_three',
                'pic_four',
                'other_doc',
                'oc_cc_doc',
                'conversion_deed',
                'tdr_documents',
                'estimates',
                'techinal_section',
                'administrative_approval',
                'final_bill'
            ])) {
                $rules[$field] = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
            }
            // For numeric fields
            elseif (in_array($field, ['length', 'breadth'])) {
                $rules[$field] = 'required|numeric';
            }
            // For regex fields
            elseif (in_array($field, ['survey_no', 'group_no', 'part_no'])) {
                $rules[$field] = str_replace('nullable', 'required', $rule);
            }
            // Default: just required
            else {
                $rules[$field] = 'required';
            }
        }
    }

    return $rules;
}

}
