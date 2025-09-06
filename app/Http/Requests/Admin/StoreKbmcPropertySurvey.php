<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreKbmcPropertySurvey extends FormRequest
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
        if ($this->input('action') === 'draft'){
            return [
            'malmata_types'=>'nullable',
            'ward'=>'nullable',
            'address'=>'nullable',
            'survey_no' => 'nullable',
            'group_no'  => 'nullable',
            'part_no'   => 'nullable',
            // 'state_of_affairs'=>'nullable',
            'compound_wall'=>'nullable',
            'is_eligible_to_admission'=>'nullable',
            'area'=>'nullable',
            'type_of_property_transfer'=>'nullable',
            'construction_year'=>'nullable',
            'geo_location'=>'nullable',
            'other_information'=>'nullable',
            'property_layout'=>'nullable',
            'survey_no_doc'=>'nullable',
            'seven_tewelve'=>'nullable',
            'pic_one'=>'nullable',
            'pic_two'=>'nullable',
            'pic_three'=>'nullable',
            'pic_four'=>'nullable',
            'other_doc'=>'nullable',
            'oc_cc_doc'=>'nullable',
            'conversion_deed'=>'nullable',
            'tdr_documents'=>'nullable',
            // 'estimates'=>'nullable|required_if:type_of_property_transfer,कु.ब.न.प. द्वारे बांधलेले',
            // 'techinal_section'=>'nullable|required_if:type_of_property_transfer,कु.ब.न.प. द्वारे बांधलेले',
            // 'administrative_approval'=>'nullable|required_if:type_of_property_transfer,कु.ब.न.प. द्वारे बांधलेले',
            // 'final_bill'=>'nullable|required_if:type_of_property_transfer,कु.ब.न.प. द्वारे बांधलेले',
            'estimates'=>'nullable',
            'techinal_section'=>'nullable',
            'administrative_approval'=>'nullable',
            'final_bill'=>'nullable',
            'sub_malmata' => 'nullable|required_if:malmata_types,उद्यान,शौचालय,शाळा',
            'length'=>'nullable|numeric',
            'breadth'=>'nullable|numeric',
            'longitude'=>'nullable',
            'lattitude'=>'nullable',
            'user'=>'nullable',
            'present_condition'=>'nullable',
            'is_it_in_use'=>'nullable',
            'is_it_rented'=>'nullable',
            'rented_has_been_fixed'=>'nullable',
            'reservation_num'=>'nullable'
        ];
      }
        return [
            'malmata_types'=>'required',
            'ward'=>'required',
            'address'=>'required',
            'survey_no' => 'required',
            'group_no'  => 'required',
            'part_no'   => 'required',
            // 'state_of_affairs'=>'required',
            'compound_wall'=>'required',
            'is_eligible_to_admission'=>'required',
            'area'=>'required|numeric',
            'type_of_property_transfer'=>'required',
            'construction_year'=>'required',
            'geo_location'=>'required',
            'other_information'=>'required',
            'property_layout'=>'required',
            'survey_no_doc'=>'required',
            'seven_tewelve'=>'required',
            'pic_one'=>'required',
            'pic_two'=>'required',
            'pic_three'=>'required',
            'pic_four'=>'required',
            'other_doc'=>'required',
            'oc_cc_doc'=>'required_if:type_of_property_transfer,accommodation reservation',
            'conversion_deed'=>'required_if:type_of_property_transfer,accommodation reservation',
            'tdr_documents'=>'required_if:type_of_property_transfer,accommodation reservation',
            'estimates'=>'required_if:type_of_property_transfer,कु.ब.न.प. द्वारे बांधलेले',
            'techinal_section'=>'required_if:type_of_property_transfer,कु.ब.न.प. द्वारे बांधलेले',
            'administrative_approval'=>'required_if:type_of_property_transfer,कु.ब.न.प. द्वारे बांधलेले',
            'final_bill'=>'required_if:type_of_property_transfer,कु.ब.न.प. द्वारे बांधलेले',
            // 'estimates'=>'required',
            // 'techinal_section'=>'required',
            // 'administrative_approval'=>'required',
            // 'final_bill'=>'required',
            'sub_malmata' => 'required_if:malmata_types,उद्यान,शौचालय,शाळा',
            'length'=>'required|numeric',
            'breadth'=>'required|numeric',
            'longitude'=>'required',
            'lattitude'=>'required',
            'user'=>'required',
            'present_condition'=>'required',
            'is_it_in_use'=>'required',
            'is_it_rented'=>'required',
            'rented_has_been_fixed'=>'required',
            'reservation_num'=>'required'
        ];
    }
}
