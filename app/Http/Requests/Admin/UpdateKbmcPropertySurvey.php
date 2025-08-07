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
        return [
            'malmata_types'=>'required',
            'ward'=>'required',
            'address'=>'required',
            'survey_no' => ['required', 'regex:/^[A-Za-z0-9]+$/'],
            'group_no'  => ['required', 'regex:/^[A-Za-z0-9]+$/'],
            'part_no'   => ['required', 'regex:/^[A-Za-z0-9]+$/'],
            // 'state_of_affairs'=>'required',
            'compound_wall'=>'required',
            'is_eligible_to_admission'=>'required',
            'area'=>'required',
            'type_of_property_transfer'=>'required',
            'construction_year'=>'required',
            'geo_location'=>'required',
            'other_information'=>'nullable',
            'sub_malmata' => 'required_if:malmata_types,उद्यान,शौचालय,शाळा',
            // 'sub_malmata'=> 'nullable',
            'length'=>'required|numeric',
            'breadth'=>'required|numeric',
            'longitude'=>'required',
            'lattitude'=>'required',
            'user'=>'required',
            'present_condition'=>'required',
            'is_it_in_use'=>'required',
            'is_it_rented'=>'required',
            // 'property_layout'=>'required',
            // 'survey_no_doc'=>'required',
            // 'seven_tewelve'=>'required',
            // 'estimates'=>'required',
            // 'techinal_section'=>'required',
            // 'administrative_approval'=>'required',
            // 'final_bill'=>'required',
            // 'pic_one'=>'required',
            // 'pic_two'=>'required',
            // 'pic_three'=>'required',
            // 'pic_four'=>'required'
        ];
    }
}
