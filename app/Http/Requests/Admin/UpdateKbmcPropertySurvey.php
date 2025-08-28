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
      public function rules()
     {
    // === Common rules ===
       $rules = [
        'malmata_types' => 'required',
        'ward' => 'required',
        'address' =>'required',
        'survey_no' =>'required',
        'group_no' =>'required',
        'part_no' =>'required',
        'compound_wall' =>'required',
        'is_eligible_to_admission' => 'required',
        'area' => 'required',
        'type_of_property_transfer' => 'required',
        'construction_year' => 'required',
        'geo_location' => 'required',
        'other_information' => 'required',

        'other_doc' => 'nullable',
        'oc_cc_doc' => 'nullable',
        'conversion_deed' => 'nullable',
        'tdr_documents' => 'nullable',
        'estimates' => 'nullable',
        'techinal_section' => 'nullable',
        'administrative_approval' => 'nullable',
        'final_bill' => 'nullable',

        'sub_malmata' => 'nullable|required_if:malmata_types,उद्यान,शौचालय,शाळा',
        'length' => 'required',
        'breadth' => 'required',
        'longitude' => 'nullable',
        'lattitude' => 'nullable',
        'user' => 'nullable',
        'present_condition' => 'required',
        'is_it_in_use' => 'nullable',
        'is_it_rented' => 'nullable',
        'rented_has_been_fixed'=>'required'
    ];

    // === CREATE (POST) ===
    if ($this->isMethod('post')) {

        $rules['property_layout'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
        $rules['survey_no_doc']   = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
        $rules['seven_tewelve']   = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';

        $rules['pic_one']   = 'required|image|mimes:jpg,jpeg,png,pdf|max:2048';
        $rules['pic_two']   = 'required|image|mimes:jpg,jpeg,png,pdf|max:2048';
        $rules['pic_three'] = 'required|image|mimes:jpg,jpeg,png,pdf|max:2048';
        $rules['pic_four']  = 'required|image|mimes:jpg,jpeg,png,pdf|max:2048';
    }

    // === EDIT (PUT/PATCH) ===
    if ($this->isMethod('put') || $this->isMethod('patch')) {
        $rules['property_layout'] = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048';
        $rules['survey_no_doc']   = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048';
        $rules['seven_tewelve']   = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048';

        $rules['pic_one']   = 'nullable|image|mimes:jpg,jpeg,png,pdf|max:2048';
        $rules['pic_two']   = 'nullable|image|mimes:jpg,jpeg,png,pdf|max:2048';
        $rules['pic_three'] = 'nullable|image|mimes:jpg,jpeg,png,pdf|max:2048';
        $rules['pic_four']  = 'nullable|image|mimes:jpg,jpeg,png,pdf|max:2048';
    }

    return $rules;
 }




    // public function messages()
    // {
    //     return [
    //         'pic_one.required' => 'कृपया पहली तस्वीर अपलोड करें।',
    //         'pic_two.required' => 'कृपया दूसरी तस्वीर अपलोड करें।',
    //         'pic_three.required' => 'कृपया तीसरी तस्वीर अपलोड करें।',
    //         'pic_four.required' => 'कृपया चौथी तस्वीर अपलोड करें।',
    //         'property_layout.required' => 'कृपया प्रॉपर्टी लेआउट अपलोड करें।',
    //         'survey_no_doc.required' => 'कृपया सर्वे नंबर डॉक्यूमेंट अपलोड करें।',
    //         'seven_tewelve.required' => 'कृपया 7/12 डॉक्यूमेंट अपलोड करें।',
    //     ];
    // }
}


