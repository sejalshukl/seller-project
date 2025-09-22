<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KbmcPropertySurvey;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\StoreKbmcPropertySurvey;
use App\Http\Requests\Admin\UpdateKbmcPropertySurvey;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class KbmcPropertySurveyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $surveyproperty = KbmcPropertySurvey::where('is_draft', 0)->latest()->get();

        return view('admin.kbmcpropertysurvey')->with([
            'surveyproperty' => $surveyproperty
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKbmcPropertySurvey $request)
    {
        try {
            // DB::beginTransaction();
            // dd($request->all());
            // Get validated input
            $input = $request->validated();
            // dd($input);
            //  Log::info('input',[$input]);
            // Check action
            if ($request->input('action') === 'submit') {
                $input['is_draft'] = 0; // Submit button clicked
            } else {
                $input['is_draft'] = 1; // Draft or fallback

            }
            //  Log::info('input 53',[$input]);
            // Create record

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

            // dd($imageFields);
            // Handle each image input
            foreach ($imageFields as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $path = $file->store('kbmc_images', 'public'); // saves to storage/app/public/kbmc_images
                    $input[$field] = $path; // store path in the input to save in DB
                }
            }

            KbmcPropertySurvey::create($input);

            // DB::commit();

            return response()->json([
                'success' => $input['is_draft']
                    ? 'Saved as draft successfully!'
                    : 'Submitted successfully!'
            ]);
        } catch (\Exception $e) {
            // \Log::info($e);
            // DB::rollBack();
            return $this->respondWithAjax($e, 'creating', 'kbmcsurveyreport');
        }
    }

    public function draft()
    {
        $surveyproperty = KbmcPropertySurvey::where('is_draft', 1)
            ->latest()
            ->get();
        return view('admin.draft')->with(['surveyproperty' => $surveyproperty]);
    }

    public function submmited()
    {
        $surveyproperty = KbmcPropertySurvey::where('is_draft', 0)
            ->latest()
            ->get();
        return view('admin.submmited')->with(['surveyproperty' => $surveyproperty]);
    }


     public function show(string $id)
     {
        // dd($request->all());
      try {
        $surveyproperty = KbmcPropertySurvey::findOrFail($id);
        // dd($surveyproperty);
        // Return the data as a JSON response
        return response()->json([
            'result' => 1,
            'surveyproperty' => $surveyproperty
        ]);
      } catch (\Exception $e) {
        // Return error response in case of failure
        return response()->json([
            'result' => 0,
            'message' => 'Error retrieving kbmcproperty survey information.',
            'error' => $e->getMessage(),
        ]);
    }
   }

    /**
     * Display the specified resource.
     */
//    public function show($id)
// {
//     $property = KbmcPropertySurvey::find($id);

//     if (!$property) {
//         return response()->json(['error' => 'Property not found'], 404);
//     }

//     return response()->json([
//         'Malmata Types' => $property->malmata_types,
//         'Ward' => $property->ward,
//         'Address' => $property->address,
//         'Survey Number' => $property->survey_no,
//         'Group Number' => $property->group_no,
//         'Part Number' => $property->part_no,
//         'State Of Affairs' => $property->state_of_affairs,
//         'Compound Wall' => $property->compound_wall,
//         'Eligible To Admission' => $property->is_eligible_to_admission,
//         'Area' => $property->area,
//         'Property Layout' => $property->property_layout,
//         'Other Information' => $property->other_information,
//         'Construction Year' => $property->construction_year,
//         'Geo Location' => $property->geo_location,
//         // Add more fields if needed
//     ]);
// }




    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //  dd($request->all());
        $surveyproperty = KbmcPropertySurvey::find($id);
        // Log::info($surveyproperty);
        if ($surveyproperty) {
            $response = [
                'result' => 1,
                'surveyproperty' => $surveyproperty
            ];
        } else {
            $response = ['result' => 0];
        }

        return response()->json($response);
    }


    /**
     * Update the specified resource in storage.
     */
    // public function update(UpdateKbmcPropertySurvey $request, $id)
    // {
    //     try {
    //         // dd($request->all());
    //         DB::beginTransaction();

    //         $surveyproperty = KbmcPropertySurvey::findOrFail($id);
    //         // dd($surveyproperty);
    //         $input = $request->validated();
    //         // dd($input);
    //         if ($request->input('action') === 'submit') {
    //             $input['is_draft'] = 0;
    //         } else {
    //             $input['is_draft'] = 1;
    //         }

    //         // List of image fields
    //         $imageFields = [
    //             'pic_one',
    //             'pic_two',
    //             'pic_three',
    //             'pic_four',
    //             'other_doc',
    //             'property_layout',
    //             'survey_no_doc',
    //             'seven_tewelve',
    //             'tdr_documents',
    //             'conversion_deed',
    //             'oc_cc_doc'
    //         ];

    //         foreach ($imageFields as $field) {
    //             if ($request->hasFile($field)) {
    //                 // Optional: Delete old image if it exists
    //                 if ($surveyproperty->$field && Storage::disk('public')->exists($surveyproperty->$field)) {
    //                     Storage::disk('public')->delete($surveyproperty->$field);
    //                 }

    //                 // Store new image
    //                 $path = $request->file($field)->store('kbmc_images', 'public');
    //                 $input[$field] = $path;
    //             }
    //         }

    //         $surveyproperty->update($input);

    //         DB::commit();

    //         return response()->json([
    //             'success' => $input['is_draft']
    //                 ? 'Saved as draft successfully!'
    //                 : 'Updated and submitted successfully!'
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return $this->respondWithAjax($e, 'updating', 'kbmcpropertysurvey');
    //     }
    // }

    public function update(UpdateKbmcPropertySurvey $request, $id)
    {
        try {
            $surveyproperty = KbmcPropertySurvey::findOrFail($id);
            $input = $request->all();

            $isSubmit = $request->input('action') === 'submit';
            $input['is_draft'] = $isSubmit ? 0 : 1;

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

            foreach ($imageFields as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $path = $file->store('kbmc_images', 'public');
                    $input[$field] = $path;
                }
            }

            $surveyproperty->update($input);

            return response()->json([
                'success' => $isSubmit
                    ? 'Updated and submitted successfully!'
                    : 'Saved as draft successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Something went wrong: ' . $e->getMessage()
            ], 500);
        }
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();
            $surveyproperty = KbmcPropertySurvey::findOrFail($id);
            $surveyproperty->delete();
            DB::commit();
            return response()->json(['success' => 'kbmcsurveyreport deleted successfully!']);
        } catch (\Exception $e) {
            return $this->respondWithAjax($e, 'deleting', 'kbmcsurveyreport');
        }
    }



    protected function respondWithAjax($e, $action = '', $entity = '')
    {
        DB::rollBack();

        return response()->json([
            'error' => "An error occurred while $action the $entity.",
            'message' => $e->getMessage(),
        ], 500);
    }

    public function viewProertySurvey()
    {
        $propertyTypes = [
            'उद्यान',
            'समाज मंदिर',
            'मोकळी जागा',
            'जिमखाना',
            'जिम',
            'अभ्यासिका',
            'वाचनालय',
            'शॉपिंग सेंटर',
            'भाजी मार्केट',
            'हॉल',
            'दवाखाना',
            'वाहन तळ',
            'टाऊन सेंटर',
            'शौचालय',
            'मैदाने',
            'शाळा',
            'इतर',
            'नगर भवन',
            'महिला कल्याण केंद्र',
            'डिस्पेंसरी',
            'शॉपिंग सेंटर व भाजी मार्किट',
            'कल्चरल सेंटर'
        ];

        // Get survey records from DB grouped by type
        $surveyproperty = KbmcPropertySurvey::where('is_draft', 0)
            ->latest()
            ->get()
            ->groupBy('malmata_types');

        return view('admin.view-proerty-survey')->with([
            'surveyproperty' => $surveyproperty,
            'propertyTypes'  => $propertyTypes
        ]);
    }
}
