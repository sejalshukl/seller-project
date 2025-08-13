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
    // Base rules (draft mode: all nullable)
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
        'property_layout' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'survey_no_doc' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'seven_tewelve' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'pic_one' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'pic_two' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'pic_three' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'pic_four' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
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

    // Image fields that should always stay nullable
    $imageFields = [
        'oc_cc_doc',
        'conversion_deed',
        'tdr_documents',
        'estimates',
        'techinal_section',
        'administrative_approval',
        'final_bill',
        'other_doc'
    ];

    // If submit → make all NON-image fields required
    if ($this->input('action') === 'submit') {
        foreach ($rules as $field => $rule) {
            if (!in_array($field, $imageFields)) {
                // If numeric field
                if (in_array($field, ['length', 'breadth'])) {
                    $rules[$field] = 'required|numeric';
                }
                // If regex field
                elseif (in_array($field, ['survey_no', 'group_no', 'part_no'])) {
                    $rules[$field] = str_replace('nullable', 'required', $rule);
                }
                // Else general required
                else {
                    $rules[$field] = 'required';
                }
            }
        }
    }

    return $rules;
    }


}
