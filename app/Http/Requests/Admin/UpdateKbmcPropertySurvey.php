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
        // Determine if submit button was clicked
        $isSubmit = $this->input('action') === 'submit';

        // Common file validation
        $fileRules = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120';

        // List of image/file fields
        $imageFields = [
            'pic_one','pic_two','pic_three','pic_four',
            'other_doc','property_layout','survey_no_doc','seven_tewelve',
            'estimates','techinal_section','administrative_approval','final_bill',
            'oc_cc_doc','conversion_deed','tdr_documents'
        ];

        // List of normal fields
        $normalFields = [
            'malmata_types','ward','address','survey_no','group_no',
            'part_no','length','breadth','longitude','lattitude',
            'reservation_num','user','present_condition','is_it_in_use',
            'is_it_rented','compound_wall','is_eligible_to_admission',
            'type_of_property_transfer','present_condition','construction_year',
            'rented_has_been_fixed','geo_location','other_information'
        ];

        $rules = [];

        // Get current record for update
        $record = $this->route('id') ? KbmcPropertySurvey::find($this->route('id')) : null;

        // IMAGE FILE VALIDATION
        foreach ($imageFields as $field) {
            if ($isSubmit) {
                if ($record) {
                    // Check if old file exists in storage
                    $hasOldFile = !empty($record->$field) && Storage::disk('public')->exists($record->$field);
                    $hasNewFile = $this->hasFile($field);

                    // Required only if no old file & no new upload
                    $rules[$field] = (!$hasOldFile && !$hasNewFile)
                        ? 'required|file|mimes:jpg,jpeg,png,pdf|max:5120'
                        : $fileRules;
                } else {
                    // For store: required if not uploaded
                    $rules[$field] = $this->hasFile($field)
                        ? $fileRules
                        : 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';
                }
            } else {
                // Draft save: optional
                $rules[$field] = $fileRules;
            }
        }

        // NORMAL FIELDS VALIDATION
        foreach ($normalFields as $field) {
            $rules[$field] = $isSubmit ? 'required|string|max:255' : 'nullable|string|max:255';
        }

        return $rules;
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'errors' => $validator->errors()
        ], 422));
    }
}
