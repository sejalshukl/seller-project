<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\KbmcPropertySurvey;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Storage;

class UpdateKbmcPropertySurvey extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // $isSubmit = $this->input('action') === 'submit';
        $action = $this->input('action');
        $isSubmit = $action === 'submit';
        $isDraft  = $action === 'draft';

        $fileRules = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120';

        $imageFields = [
            'pic_one',
            'pic_two',
            'pic_three',
            'pic_four',
            'other_doc',
            'property_layout',
            'survey_no_doc',
            'seven_tewelve',
            'estimates',
            'techinal_section',
            'administrative_approval',
            'final_bill',
            'oc_cc_doc',
            'conversion_deed',
            'tdr_documents'
        ];

        $normalFields = [
            'malmata_types',
            'ward',
            'address',
            'survey_no',
            'group_no',
            'part_no',
            'length',
            'breadth',
            'longitude',
            'lattitude',
            'reservation_num',
            'user',
            'present_condition',
            'is_it_in_use',
            'is_it_rented',
            'compound_wall',
            'is_eligible_to_admission',
            'type_of_property_transfer',
            'present_condition',
            'construction_year',
            'rented_has_been_fixed',
            'geo_location',
            'other_information'
        ];

        $rules = [];

        if ($isDraft) {
            return [];
        }

        foreach ($normalFields as $field) {
            $rules[$field] = $isSubmit ? 'required|string|max:255' : 'nullable|string|max:255';
        }

        $transferType = $this->input('type_of_property_transfer');

        if ($transferType === 'कु.ब.न.प. द्वारे बांधलेले') {
            $imageFields = ['estimates', 'techinal_section', 'administrative_approval', 'final_bill'];
        } elseif ($transferType === 'accommodation reservation') {
            $imageFields = ['oc_cc_doc', 'conversion_deed', 'tdr_documents'];
        } else {
            $imageFields = [];
        }

        // $record = $this->route('id') ? KbmcPropertySurvey::find($this->route('id')) : null;
        $record = $this->edit_model_id ? KbmcPropertySurvey::find($this->edit_model_id) : null;

        foreach ($imageFields as $field) {
            if ($isSubmit) {
                if ($record && !empty($record->$field) && Storage::disk('public')->exists($record->$field)) {
                    $rules[$field] = $fileRules;
                } else {
                    $rules[$field] = 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';
                }
            } else {
                $rules[$field] = $fileRules;
            }
        }

        // foreach ($normalFields as $field) {
        //     $rules[$field] = $isSubmit ? 'required|string|max:255' : 'nullable|string|max:255';
        // }

        return $rules;
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'errors' => $validator->errors()
        ], 422));
    }
}
