<x-admin.layout>
    <x-slot name="title">Kbmc Property Survey</x-slot>
    <x-slot name="heading">Kbmc Property Survey</x-slot>

    <!-- Add Form -->
    <div class="row" id="addContainer" style="display:none;">
        <div class="col-sm-12">
            <div class="card">
                <meta http-equiv="Permissions-Policy" content="geolocation=(self)">
                <header class="card-header">
                    <h4 class="card-title">Add Kbmc Property Survey</h4>
                </header>
                <form class="theme-form" name="addForm" id="addForm" enctype="multipart/form-data">
                    @csrf

                    <div class="card-body">
                        <input type="hidden" name="is_draft" id="is_draft" value="0">
                        <div class="mb-3 row">
                            <div class="col-md-4">
                                <label class="col-form-label" for="malmata_types">Property Types/मालमत्ता प्रकार<span
                                        class="text-danger">*</span></label>
                                <select name="malmata_types" id="malmata_types" class="form-select">
                                    <option value="" class="">--Select Malmata Types/मालमत्ता प्रकार--
                                    </option>
                                    <option value="उद्यान">उद्यान</option>
                                    <option value="समाज मंदिर">समाज मंदिर</option>
                                    <option value="मोकळी जागा">मोकळी जागा</option>
                                    <option value="जिमखाना">जिमखाना</option>
                                    <option value="जिम">जिम</option>
                                    <option value="अभ्यासिका">अभ्यासिका</option>
                                    <option value="वाचनालय">वाचनालय</option>
                                    <option value="शॉपिंग सेंटर">शॉपिंग सेंटर</option>
                                    <option value="भाजी मार्केट">भाजी मार्केट</option>
                                    <option value="हॉल">हॉल </option>
                                    <option value="दवाखाना">दवाखाना </option>
                                    <option value="वाहन तळ">वाहन तळ</option>
                                    <option value="टाऊन सेंटर">टाऊन सेंटर</option>
                                    <option value="शौचालय">शौचालय</option>
                                    <option value="मैदाने">मैदाने</option>
                                    <option value="शाळा">शाळा</option>
                                    <option value="इतर">इतर</option>
                                    <option value="नगर भवन">नगर भवन</option>
                                    <option value="महिला कल्याण केंद्र">महिला कल्याण केंद्र</option>
                                    <option value="डिस्पेंसरी">डिस्पेंसरी</option>
                                    <option value="शॉपिंग सेंटर व भाजी मार्किट">शॉपिंग सेंटर व भाजी मार्किट</option>
                                    <option value="कल्चरल सेंटर">कल्चरल सेंटर</option>
                                </select>
                                <span class="text-danger invalid malmata_types_err"></span>
                            </div>
                            <div class="col-md-4 d-none" id="sub_dropdown_container">
                                <label class="col-form-label" for="sub_malmata">Sub Types/उप प्रकार</label>
                                <select name="sub_malmata" id="sub_malmata" class="form-select">
                                    <option value="">--Select Sub Type--</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="ward">Ward/वॉर्ड<span
                                        class="text-danger">*</span></label>
                                <select name="ward" id="ward" class="form-select">
                                    <option value="" class="">--Select Ward--</option>
                                    @for ($i = 1; $i <= 47; $i++)
                                        <option value="वॉर्ड {{ $i }}">वॉर्ड {{ $i }}</option>
                                    @endfor
                                </select>
                                <span class="text-danger invalid ward_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="address">Address/पत्ता<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="address" name="address"
                                    placeholder="Enter Address">
                                <span class="text-danger invalid address_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="survey_no">Survey Number/सर्वे क्र<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="survey_no" name="survey_no"
                                    placeholder="Enter survey no">
                                <span class="text-danger invalid survey_no_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="group_no">Gut Number/गट क्रमांक<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="group_no" name="group_no"
                                    placeholder="Enter group no">
                                <span class="text-danger invalid group_no_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="part_no">Hissa Number/हिस्सा क्र<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="part_no" name="part_no"
                                    placeholder="Enter port no">
                                <span class="text-danger invalid part_no_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="user" class="col-form-label">User/वापरकर्ता ?<span
                                        class="text-danger">*</span></label>
                                <select name="user" id="user" class="form-select">
                                    <option value="" class="">--User/वापरकर्ता ?--</option>
                                    <option value="इतर">इतर</option>
                                    <option value="कु.ब.न.प.">कु.ब.न.प.</option>
                                </select>
                                <span class="text-danger invalid user_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="present_condition" class="col-form-label">Present
                                    Condition/सध्यस्थिति<span class="text-danger">*</span></label>
                                <select name="present_condition" id="present_condition" class="form-select">
                                    <option value="" class="">--Select Present Condition/सध्यस्थिति--
                                    </option>
                                    <option value="बिल्डिंग">बिल्डिंग</option>
                                    <option value="मोकळी जागा">मोकळी जागा</option>
                                </select>
                                <span class="text-danager invalid present_condition_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="is_it_in_use" class="col-form-label">Is It In Use ?/वापरात आहे का ?<span
                                        class="text-danger">*</span></label>
                                <select name="is_it_in_use" id="is_it_in_use" class="form-select">
                                    <option value="" class="">--Select Is It In Use ?/वापरात आहे का ?--
                                    </option>
                                    <option value="हो">हो</option>
                                    <option value="नाही">नाही</option>
                                </select>
                                <span class="text-danger invalid is_it_in_use_err "></span>
                            </div>
                            <div class="col-md-4">
                                <label for="is_it_rented" class="col-form-label">It Is Rented ? / भाड्याने दिले आहे का
                                    ? <span class="text-danger">*</span></label>
                                <select name="is_it_rented" id="is_it_rented" class="form-select">
                                    <option value="" class="">--Select It Is Rented ? / भाड्याने दिले आहे
                                        का ?--</option>
                                    <option value="हो" class="">हो</option>
                                    <option value="नाही">नाही</option>
                                </select>
                                <span class="text-danger invalid is_it_rented_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="compound_wall">Compound Wall/कंपाऊंड वॉल आहे
                                    का?<span class="text-danger">*</span></label>
                                <select name="compound_wall" id="compound_wall" class="form-select">
                                    <option value="" class="">--Compound Wall/कंपाऊंड वॉल आहे का?--
                                    </option>
                                    <option value="हो" class="">हो</option>
                                    <option value="नाही" class="">नाही</option>
                                </select>
                                <span class="text-danger invalid compound_wall_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="is_eligible_to_admission">Is Entrance
                                    Available/योग्य प्रवेश उपलब्ध आहे का?<span class="text-danger">*</span></label>
                                <select name="is_eligible_to_admission" id="is_eligible_to_admission"
                                    class="form-select">
                                    <option value="" class="">--Is Eligible to To Admission / योग्य प्रवेश
                                        उपलब्ध आहे का?--</option>
                                    <option value="हो" class="">हो</option>
                                    <option value="नाही" class="">नाही</option>
                                </select>
                                <span class="text-danger invalid is_eligible_to_admission_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="length" class="col-form-label">Length <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="addlength" name="length"
                                    placeholder="Enter Length" step="any">
                                <span class="text-danger invalid length_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="breadth" class="col-form-label">Breadth <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="addbreadth" name="breadth"
                                    placeholder="Enter Breadth" step="any">
                                <span class="text-danger invalid breadth_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="area">Area/क्षेत्रफळ<span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="addarea" name="area"
                                    placeholder="Enter area" readonly>
                                <span class="text-danger invalid area_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="type_of_property_transfer">Type Of Property
                                    Transfer/मालमत्ता हस्तांतरित प्रकार<span class="text-danger">*</span></label>
                                <select name="type_of_property_transfer" id="type_of_property_transfer"
                                    class="form-select">
                                    <option value="">--Select Type of Property Transfer--</option>
                                    <option value="accommodation reservation">accommodation reservation</option>
                                    <option value="कु.ब.न.प. द्वारे बांधलेले">कु.ब.न.प. द्वारे बांधलेले</option>
                                </select>
                                <span class="text-danger invalid type_of_property_transfer_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="reservation_num" class="col-form-label">Reservation No/आरक्षण क्रमांक<span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="reservation_num"
                                    name="reservation_num" placeholder="Enter reservation number">
                                <span class="text-danger invalid reservation_num_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="construction_year">Construction Year/बांधकाम
                                    वर्ष<span class="text-danger">*</span></label>
                                <select name="construction_year" id="construction_year" class="form-select">
                                    <option value="" selected disabled>--Construction Year/बांधकाम वर्ष--
                                    </option>
                                    @for ($year = 1990; $year <= now()->year; $year++)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                </select>
                                <span class="text-danger invalid construction_year_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="rented_has_been_fixed" class="col-form-label">Has the rent been fixed by
                                    the three-member committee? / त्रिसदस्य समितीकडून भाडे निश्चिती झाली आहे का?<span
                                        class="text-danger">*</span></label>
                                <select name="rented_has_been_fixed" id="rented_has_been_fixed" class="form-control">
                                    <option value="">--त्रिसदस्य समितीकडून भाडे निश्चिती झाली आहे का?--</option>
                                    <option value="हो" class="">हो</option>
                                    <option value="नाही" class="">नाही</option>
                                </select>
                                <span class="text-danger invalid rented_has_been_fixed_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="geo_location">Geo Location/भौगोलिक स्थान <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="geo_location" name="geo_location"
                                    placeholder="Enter Geo Location">
                                <span class="text-danger invalid geo_location_err"></span>
                            </div>
                            <div class="col-md-12 mt-3">
                                <button type="button" class="btn btn-primary" onclick="getLocation()">Get Current
                                    Location</button>
                            </div>
                            <div class="col-md-4">
                                <label for="lattitude" class="col-form-label">Latitude <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="lattitude" name="lattitude"
                                    placeholder="Latitude" onchange="addAddressFromCoords()">
                                <span class="text-danger invalid lattitude_err"></span>
                            </div>

                            <div class="col-md-4">
                                <label for="longitude" class="col-form-label">Longitude <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="longitude" name="longitude"
                                    placeholder="Longitude" onchange="addAddressFromCoords()">
                                <span class="text-danger invalid longitude_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="other_information">Other Information/इतर
                                    माहिती<span class="text-danger"></span></label>
                                <input type="text" class="form-control" id="other_information"
                                    name="other_information" placeholder="Enter Other Information">
                                <span class="text-danger invalid other_information_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="property_layout">Property Layout/मालमत्ता
                                    लेआउट<span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="property_layout"
                                    name="property_layout" placeholder="please choose the file">
                                <span class="text-danger invalid property_layout_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="survey_no_doc">Survey Number Doc/सर्वे क्र<span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="survey_no_doc" name="survey_no_doc"
                                    placeholder="please choose the file">
                                <span class="text-danger invalid survey_no_doc_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="seven_tewelve">7/12 / ७/१२ <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="seven_tewelve" name="seven_tewelve"
                                    placeholder="please choose the file">
                                <span class="text-danger invalid seven_tewelve_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="pic_one" class="col-form-label">Photo 1 <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="pic_one" name="pic_one"
                                    placeholder="please choose file">
                                <span class="text-danger invalid pic_one_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="pic_two" class="col-form-label">photo 2 <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="pic_two" name="pic_two"
                                    placeholder="please choose file">
                                <span class="text-danger invalid pic_two_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="pic_three" class="col-form-label">photo 3 <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="pic_three" name="pic_three"
                                    placeholder="Please choose the file">
                                <span class="text-danger invalid pic_three_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="pic_four" class="col-form-label">photo 4 <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="pic_four" name="pic_four"
                                    placeholder="Please choose the file">
                                <span class="text-danger invalid pic_four_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="other_doc" class="col-form-label">Other Documents <span
                                        class="text-danger"></span></label>
                                <input type="file" class="form-control" id="other_doc" name="other_doc"
                                    placeholder="Please choose the file">
                                <span class="text-danger invalid other_doc_err"></span>
                            </div>
                            <div id="file-upload-section" style="display: none;">
                                <div class="col-md-4">
                                    <label class="col-form-label" for="estimates">Estimates/अंदाज<span
                                            class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="estimates" name="estimates">
                                    <span class="text-danger invalid estimates_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="techinal_section">Techinical Sanction/तांत्रिक
                                        मान्यता<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="techinal_section"
                                        name="techinal_section">
                                    <span class="text-danger invalid techinal_section_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="administrative_approval">Administrative
                                        Approval/प्रशासकीय मान्यता<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="administrative_approval"
                                        name="administrative_approval">
                                    <span class="text-danger invalid administrative_approval_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="final_bill">Final Bill/अंतिम बिल<span
                                            class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="final_bill" name="final_bill">
                                    <span class="text-danger invalid final_bill_err"></span>
                                </div>
                            </div>
                            <div id="files-uploads-sections" style="display: none;">
                                <div class="col-md-4">
                                    <label class="col-form-label" for="oc_cc_doc">Oc-Cc/ बांधकाम पूर्णत्वाचा
                                        दाखला<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="oc_cc_doc" name="oc_cc_doc">
                                    <span class="text-danger invalid oc_cc_doc_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="conversion_deed">conversion deed / खरेदी
                                        प्रमाणपत्र<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="conversion_deed"
                                        name="conversion_deed">
                                    <span class="text-danger invalid conversion_deed_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="tdr_documents">TDR Documents / TDR
                                        प्रमाणपत्र<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="tdr_documents"
                                        name="tdr_documents">
                                    <span class="text-danger invalid tdr_documents_err"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" id="addSubmit" name="action"
                            value="submit">Submit</button>
                        <button type="submit" class="btn btn-primary" id="saveAsDraft" name="action"
                            value="draft">Save As Draft</button>
                        <button type="reset" class="btn btn-warning">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit form -->
    <div class="row" id="editContainer" style="display:none;">
        <div class="col">
            <form class="form-horizontal form-bordered" method="post" id="editForm">
                @csrf
                <section class="card">
                    <header class="card-header">
                        <h4 class="card-title">Edit Kbmc Property Survey</h4>
                    </header>

                    <div class="card-body py-2">

                        <input type="hidden" id="edit_model_id" name="edit_model_id" value="">
                        <div class="mb-3 row">

                            <div class="col-md-4">
                                <label class="col-form-label" for="malmata_types">
                                    Property Types/मालमत्ता प्रकार <span class="text-danger">*</span>
                                </label>
                                <select name="malmata_types" id="edit_malmata_types" class="form-select"
                                    data-edit-main="{{ old('malmata_types', $model->malmata_types ?? '') }}">
                                    <option value="">--Select Malmata Types/मालमत्ता प्रकार--</option>
                                    @php
                                        $malmataTypes = [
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
                                            'कल्चरल सेंटर',
                                        ];
                                    @endphp
                                    @foreach ($malmataTypes as $type)
                                        <option value="{{ $type }}"
                                            {{ old('malmata_types', $model->malmata_types ?? '') == $type ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-danger invalid malmata_types_err"></span>
                            </div>

                            <div class="col-md-4 d-none" id="edit_sub_dropdown_container">
                                <label class="col-form-label" for="sub_malmata">
                                    Sub Types/उप प्रकार
                                </label>
                                <select name="sub_malmata" id="edit_sub_malmata" class="form-control"
                                    data-edit-sub="{{ old('sub_malmata', $model->sub_malmata ?? '') }}">
                                    <option value="">--Select Sub Type--</option>
                                </select>
                                <span class="text-danger invalid sub_malmata_err"></span>
                            </div>

                            <div class="col-md-4">
                                <label class="col-form-label" for="ward">Ward/वार्ड<span
                                        class="text-danger">*</span></label>
                                <select name="ward" id="ward" class="form-select">
                                    <option value="" class="">--Select Ward/वार्ड--</option>
                                    @for ($i = 1; $i <= 47; $i++)
                                        <option value="वॉर्ड {{ $i }}"
                                            {{ isset($data->ward) && $data->ward == "वॉर्ड $i" ? 'selected' : '' }}>
                                            वॉर्ड {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                                <span class="text-danger invalid ward_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="address">Address/पत्ता<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="address" name="address"
                                    type="text" placeholder="Enter Address">
                                <span class="text-danger invalid address_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="survey_no">Survey Number/सर्वे क्र<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="survey_no" name="survey_no"
                                    type="text" placeholder="Enter survey no">
                                <span class="text-danger invalid survey_no_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="group_no">Gut Number/गट क्र<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="group_no" name="group_no"
                                    type="text" placeholder="Enter group no">
                                <span class="text-danger invalid group_no_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="part_no">Hissa Number/हिस्सा क्र<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="part_no" name="part_no"
                                    type="text" placeholder="Enter part no">
                                <span class="text-danger invalid part_no_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="user" class="col-form-label">User/वापरकर्ता ?<span
                                        class="text-danger">*</span></label>
                                <select name="user" id="user" class="form-select">
                                    <option value="" class="">--User/वापरकर्ता ?--</option>
                                    <option value="इतर">इतर</option>
                                    <option value="कु.ब.न.प.">कु.ब.न.प.</option>
                                </select>
                                <span class="text-danger invalid user_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="present_condition" class="col-form-label">Present
                                    Condition/सध्यस्थिति<span class="text-danger">*</span></label>
                                <select name="present_condition" id="present_condition" class="form-select">
                                    <option value="" class="">--Select Present Condition/सध्यस्थिति--
                                    </option>
                                    <option value="बिल्डिंग">बिल्डिंग</option>
                                    <option value="मोकळी जागा">मोकळी जागा</option>
                                </select>
                                <span class="text-danager invalid present_condition_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="is_it_in_use" class="col-form-label">Is It In Use ?/वापरात आहे का ?<span
                                        class="text-danger">*</span></label>
                                <select name="is_it_in_use" id="is_it_in_use" class="form-select">
                                    <option value="" class="">--Select Is It In Use ?/वापरात आहे का ?--
                                    </option>
                                    <option value="हो">हो</option>
                                    <option value="नाही">नाही</option>
                                </select>
                                <span class="text-danger invalid is_it_in_use_err "></span>
                            </div>
                            <div class="col-md-4">
                                <label for="is_it_rented" class="col-form-label">It Is Rented ? / भाड्याने दिले आहे का
                                    ? <span class="text-danger">*</span></label>
                                <select name="is_it_rented" id="is_it_rented" class="form-select">
                                    <option value="" class="">--Select It Is Rented ? / भाड्याने दिले आहे
                                        का ?--</option>
                                    <option value="हो" class="">हो</option>
                                    <option value="नाही">नाही</option>
                                </select>
                                <span class="text-danger invalid is_it_rented_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="compound_wall">Compound Wall/कंपाऊंड वॉल आहे
                                    का?<span class="text-danger">*</span></label>
                                <select name="compound_wall" id="compound_wall" class="form-select">
                                    <option value="" class="">--Select compound_wall/कंपाऊंड वॉल आहे का?--
                                    </option>
                                    <option value="हो" class="">हो</option>
                                    <option value="नाही" class="">नाही</option>
                                </select>
                                <span class="text-danger invalid compound_wall_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="is_eligible_to_admission">Is Entrance
                                    Available/योग्य प्रवेश उपलब्ध आहे का?<span class="text-danger">*</span></label>
                                <select name="is_eligible_to_admission" id="is_eligible_to_admission"
                                    class="form-select">
                                    <option value="" class="">--Select Is Eligible To Discussion/योग्य
                                        प्रवेश उपलब्ध आहे का?--</option>
                                    <option value="हो" class="">हो</option>
                                    <option value="नाही" class="">नाही</option>
                                </select>
                                <span class="text-danger invalid is_eligible_to_admission_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="length" class="col-form-label">Length<span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="editlength" name="length"
                                    type="integer" step="any" placeholder="Enter Length"
                                    value="{{ old('length', $data->length ?? '') }}">
                                <span class="text-danger invalid length_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="breadth" class="col-form-label">Breadth<span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="editbreadth" name="breadth"
                                    type="integer" step="any" placeholder="Enter Breadth"
                                    value="{{ old('breadth', $data->breadth ?? '') }}">
                                <span class="text-danger invalid breadth_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="area">Area/क्षेत्रफळ<span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="editarea" name="area"
                                    type="integer" placeholder="Enter area" readonly
                                    value="{{ old('area', $data->area ?? '') }}">
                                <span class="text-danger invalid area_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="type_of_property_transfer">Type Of Transfer
                                    Property/मालमत्ता हस्तांतरित प्रकार<span class="text-danger">*</span></label>
                                <select name="type_of_property_transfer" id="edit_type_of_property_transfer"
                                    class="form-select">
                                    <option value="">--Select Type Of Transfer Property/मालमत्ता हस्तांतरित
                                        प्रकार--</option>
                                    <option value="accommodation reservation">accommodation reservation</option>
                                    <option value="कु.ब.न.प. द्वारे बांधलेले">कु.ब.न.प. द्वारे बांधलेले</option>
                                </select>
                                <span class="text-danger invalid type_of_property_transfer_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="reservation_num" class="col-form-label">Reservation No/आरक्षण क्रमांक<span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="reservation_num"
                                    name="reservation_num" placeholder="Enter reservation number">
                                <span class="text-danger invalid reservation_num_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="construction_year">Construction Year/बांधकाम
                                    वर्ष<span class="text-danger">*</span></label>
                                <select name="construction_year" id="construction_year" class="form-select">
                                    <option value="" selected disabled>--Construction Year/बांधकाम वर्ष--
                                    </option>
                                    @for ($year = 1990; $year <= now()->year; $year++)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                </select>
                                <span class="text-danger invalid construction_year_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="rented_has_been_fixed" class="col-form-label">Has the rent been fixed by
                                    the three-member committee? / त्रिसदस्य समितीकडून भाडे निश्चिती झाली आहे का?<span
                                        class="text-danger">*</span></label>
                                <select name="rented_has_been_fixed" id="rented_has_been_fixed" class="form-control">
                                    <option value="">--त्रिसदस्य समितीकडून भाडे निश्चिती झाली आहे का?--</option>
                                    <option value="हो" class="">हो</option>
                                    <option value="नाही" class="">नाही</option>
                                </select>
                                <span class="text-danger invalid rented_has_been_fixed_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="geo_location">Geo Location/भौगोलिक स्थान<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editgeo_location" name="geo_location"
                                    type="text" placeholder="Enter geo location"
                                    value="{{ $record->geo_location ?? '' }}">
                                <span class="text-danger invalid geo_location_err"></span>
                            </div>
                            <div class="col-md-12 mt-3">
                                <button type="button" class="btn btn-primary" onclick="getLocationEdit()">Get
                                    Current Location</button>
                            </div>
                            <div class="col-md-4">
                                <label for="lattitude" class="col-form-label">Lattitude <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editlattitude" name="lattitude"
                                    placeholder="Enter lattitude" value="{{ $record->lattitude ?? '' }}"
                                    onchange="updateAddressFromCoords()">
                                <span class="text-danager invalid lattitude_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="longitude" class="col-form-label">Longitude <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editlongitude" name="longitude"
                                    placeholder="Enter longitude" value="{{ $record->longitude ?? '' }}"
                                    onchange="updateAddressFromCoords()">
                                <span class="text-danager invalid longitude_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="other_information">Other Information /इतर
                                    माहिती<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="other_information"
                                    name="other_information" type="text" placeholder="Enter other information">
                                <span class="text-danger invalid other_information_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="property_layout">Property Layout/मालमत्ता
                                    लेआउट<span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="property_layout"
                                    name="property_layout" type="text" placeholder="Enter property layout">
                                <a id="propertyLayoutViewFile" target="_blank" title="View Document">View Doc</a>
                                <span class="text-danger invalid property_layout_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="survey_no_doc">Survey Number Doc/सर्वे क्र<span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="survey_no_doc" name="survey_no_doc"
                                    type="text" placeholder="Enter survey no doc">
                                <a id="surveyNoViewfile" target="_blank" title="View Document">View Doc</a>
                                <span class="text-danger invalid survey_no_doc_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label class="col-form-label" for="seven_tewelve">7/12 / ७/१२ <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="seven_tewelve" name="seven_tewelve"
                                    type="text" placeholder="Enter seven tewelve">
                                <a id="sevenTewelveViewFile" target="_blank" title="View Document">View Doc</a>
                                <span class="text-danger invalid seven_tewelve_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="pic_one" class="col-form-label">Photo 1 <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="pic_one" name="pic_one"
                                    placeholder="please choose file">
                                <a id="picOne" target="_blank" title="View Document">View Doc</a>
                                <span class="text-danger invalid pic_one_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="pic_two" class="col-form-label">Photo 2 <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="pic_two" name="pic_two"
                                    placeholder="please choose file">
                                <a id="picTwo" target="_blank" title="View Document">View Doc</a>
                                <span class="text-danger invalid pic_two_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="pic_three" class="col-form-label">Photo 3 <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="pic_three" name="pic_three"
                                    placeholder="Please choose the file">
                                <a id="picThree" target="_blank" title="View Document">View Doc</a>
                                <span class="text-danger invalid pic_three_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="pic_four" class="col-form-label">Photo 4 <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="pic_four" name="pic_four"
                                    placeholder="Please choose the file">
                                <a id="picFour" target="_blank" title="View Document">View Doc</a>
                                <span class="text-danger invalid pic_four_err"></span>
                            </div>
                            <div class="col-md-4">
                                <label for="other_doc" class="col-form-label">Other Document<span
                                        class="text-danger"></span></label>
                                <input type="file" class="form-control" id="other_doc" name="other_doc"
                                    placeholder="Please choose the file">
                                <a id="otherDoc" target="_blank" title="View Document">View Doc</a>
                                <span class="text-danger invalid other_doc_err"></span>
                            </div>
                            <div id="filess-uploadss-sectionss" class="d-none">
                                <div class="col-md-4">
                                    <label class="col-form-label" for="estimates">Estimates/अंदाज<span
                                            class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="estimates" name="estimates"
                                        type="text" placeholder="Enter seven tewelve">
                                    <a id="estimatesOne" target="_blank" title="view document">View Doc</a>
                                    <span class="text-danger invalid estimates_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="techinal_section">Technical Sanction/तांत्रिक
                                        मान्यता<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="techinal_section"
                                        name="techinal_section" type="text" placeholder="Enter seven tewelve">
                                    <a id="technicalSection" target="_blank" title="view document">View Doc</a>
                                    <span class="text-danger invalid techinal_section_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="administrative_approval">Administrative
                                        Approval/प्रशासकीय मान्यता<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="administrative_approval"
                                        name="administrative_approval" type="text"
                                        placeholder="Enter seven tewelve">
                                    <a id="administrativeApproval" target="_blank" title="view document">View Doc</a>
                                    <span class="text-danger invalid administrative_approval_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="final_bill">Final Bill/अंतिम बिल<span
                                            class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="final_bill" name="final_bill"
                                        type="text" placeholder="Enter seven tewelve">
                                    <a id="finalBill" target="_blank" title="view document">View doc</a>
                                    <span class="text-danger invalid final_bill_err"></span>
                                </div>
                            </div>
                            <div id="edit_files" class="d-none">
                                <div class="col-md-4">
                                    <label class="col-form-label" for="oc_cc_doc">Oc-Cc/ बांधकाम पूर्णत्वाचा
                                        दाखला<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="oc_cc_doc" name="oc_cc_doc">
                                    <a id="OcView" target="_blank" title="view document">View doc</a>
                                    <span class="text-danger invalid oc_cc_doc_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="conversion_deed">conversion deed / खरेदी
                                        प्रमाणपत्र<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="conversion_deed"
                                        name="conversion_deed">
                                    <a id="conversionDead" target="_blank" title="view document">view doc</a>
                                    <span class="text-danger invalid conversion_deed_err"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="col-form-label" for="tdr_documents">TDR Documents / TDR
                                        प्रमाणपत्र<span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="tdr_documents"
                                        name="tdr_documents">
                                    <a id="tdrView" target="_blank" title="view document">View doc</a>
                                    <span class="text-danger invalid tdr_documents_err"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" id="addSubmit" name="action"
                            value="submit">Submit</button>
                        <button type="submit" class="btn btn-primary" id="saveAsDraft" name="action"
                            value="draft">Save As Draft</button>
                        <button type="reset" class="btn btn-warning">Reset</button>
                    </div>
                </section>
            </form>
        </div>
    </div>


    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                @can('kbmc-proerty-survey.create')
                    <div class="card-header">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="">
                                    <button id="addToTable" class="btn btn-primary">Add <i
                                            class="fa fa-plus"></i></button>
                                    <button id="btnCancel" class="btn btn-danger" style="display:none;">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endcan
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="buttons-datatables" class="table table-bordered nowrap align-middle"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Property Types/मालमत्ता प्रकार</th>
                                    <th>Ward/वॉर्ड</th>
                                    <th>Address/पत्ता</th>
                                    <th>Survey Number/सर्वे क्र</th>
                                    <th>Gut Number/गट क्र</th>
                                    <th>Part Number/हिस्सा क्र</th>
                                    <th>Uses/वापरकरता</th>
                                    <th>Present Condition/सध्यस्थिति</th>
                                    <th>Is It In Use??/वापरात आहे का ?</th>
                                    <th>Is It In Rented?/भाड्याने दिले आहे का ?</th>
                                    {{-- <th>State Of Affairs/सध्यस्थिति</th> --}}
                                    <th>Compound Wall/कंपाऊंड वॉल आहे का?</th>
                                    <th>Is Eligible To Admission/योग्य प्रवेश उपलब्ध आहे का?</th>
                                    <th>Area/क्षेत्रफळ</th>
                                    <th>Type Of Property Transfer/मालमत्ता हस्तांतरित प्रकार</th>
                                    <th>Reservation No/आरक्षण क्रमांक</th>
                                    <th>Construction Year/बांधकाम वर्ष</th>
                                    <th>Geo Locaton</th>
                                    <th>Other Information/इतर माहिती</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($surveyproperty as $surveypropertys)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $surveypropertys->malmata_types }}</td>
                                        <td>{{ $surveypropertys->ward }}</td>
                                        <td>{{ $surveypropertys->address }}</td>
                                        <td>{{ $surveypropertys->survey_no }}</td>
                                        <td>{{ $surveypropertys->group_no }}</td>
                                        <td>{{ $surveypropertys->part_no }}</td>
                                        <td>{{ $surveypropertys->user }}</td>
                                        <td>{{ $surveypropertys->present_condition }}</td>
                                        <td>{{ $surveypropertys->is_it_in_use }}</td>
                                        <td>{{ $surveypropertys->is_it_rented }}</td>
                                        {{-- <td>{{$surveypropertys->state_of_affairs}}</td> --}}
                                        <td>{{ $surveypropertys->compound_wall }}</td>
                                        <td>{{ $surveypropertys->is_eligible_to_admission }}</td>
                                        <td>{{ $surveypropertys->area }}</td>
                                        <td>{{ $surveypropertys->type_of_property_transfer }}</td>
                                        <td>{{ $surveypropertys->reservation_num }}</td>
                                        <td>{{ $surveypropertys->construction_year }}</td>
                                        <td>{{ $surveypropertys->geo_location }}</td>
                                        <td>{{ $surveypropertys->other_information }}</td>
                                        <td>
                                            @canany(['kbmc-proerty-survey.edit', 'kbmc-proerty-survey.draft.view'])
                                                <button class="edit-element btn btn-secondary px-2 py-1"
                                                    title="Edit letter" data-id="{{ $surveypropertys->id }}">
                                                    <i data-feather="edit"></i>
                                                </button>
                                            @endcanany

                                            @canany(['kbmc-proerty-survey.delete', 'kbmc-proerty-survey.draft.view'])
                                                <button class="btn btn-danger rem-element px-2 py-1"
                                                    title="Delete letter" data-id="{{ $surveypropertys->id }}">
                                                    <i data-feather="trash-2"></i>
                                                </button>
                                            @endcanany
                                        </td>
                                    </tr>
                                @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>



</x-admin.layout>

<script>
    $(document).ready(function() {
        if ($.fn.DataTable.isDataTable('#buttons-datatables')) {
            $('#buttons-datatables').DataTable().destroy();
        }

        $('#buttons-datatables').DataTable({
            // responsive: true,
            // scrollX: false,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            columnDefs: [{
                    targets: [0],
                    visible: true
                },
                {
                    targets: [1],
                    visible: true
                },
                {
                    targets: [4],
                    visible: true
                },
                {
                    targets: [10],
                    visible: true
                },
                {
                    targets: [14],
                    visible: true
                },
                {
                    targets: [19],
                    visible: true
                },
                {
                    targets: '_all',
                    visible: false
                }
            ]
        });
    });
</script>
{{-- Add --}}
<script>
    let clickedButton = '';

    // Detect which button was clicked
    $("#addSubmit, #saveAsDraft").on('click', function() {
        clickedButton = $(this).val(); // will be either "submit" or "draft"
    });

    $("#addForm").submit(function(e) {
        e.preventDefault();
        $("#addSubmit").prop('disabled', true);

        var formdata = new FormData(this);
        formdata.append('action', clickedButton); // append clicked button value manually

        $.ajax({
            url: '{{ route('kbmc-proerty-survey.store') }}',
            type: 'POST',
            data: formdata,
            contentType: false,
            processData: false,
            success: function(data) {
                $("#addSubmit").prop('disabled', false);
                if (!data.error2)
                    swal("Successful!", data.success, "success")
                    .then((action) => {
                        window.location.href = '{{ route('kbmc-proerty-survey.index') }}';
                    });
                else
                    swal("Error!", data.error2, "error");
            },
            statusCode: {
                422: function(responseObject, textStatus, jqXHR) {
                    $("#addSubmit").prop('disabled', false);
                    resetErrors();
                    printErrMsg(responseObject.responseJSON.errors);
                },
                500: function(responseObject, textStatus, errorThrown) {
                    $("#addSubmit").prop('disabled', false);
                    swal("Error occured!", "Something went wrong please try again", "error");
                }
            }
        });

    });
</script>

<!-- Edit -->
<script>
    $("#buttons-datatables").on("click", ".edit-element", function(e) {
        e.preventDefault();
        var model_id = $(this).attr("data-id");
        var url = "{{ route('kbmc-proerty-survey.edit', ':model_id') }}";

        $.ajax({
            url: url.replace(':model_id', model_id),
            type: 'GET',
            data: {
                '_token': "{{ csrf_token() }}"
            },
            success: function(data, textStatus, jqXHR) {
                editFormBehaviour();
                if (!data.error) {

                    let subOptionHtml = "";
                    if (data.surveyproperty.malmata_types == "उद्यान") {
                        subOptionHtml += `
                            <option ${(data.surveyproperty.sub_malmata == "उद्यान") ? 'selected' : ''} value="उद्यान">उद्यान</option>
                            <option ${(data.surveyproperty.sub_malmata == "उद्यान आणि बांधकाम") ? 'selected' : ''} value="उद्यान आणि बांधकाम">उद्यान आणि बांधकाम</option>
                        `;
                    }

                    if (data.surveyproperty.malmata_types == "शौचालय") {
                        subOptionHtml += `
                            <option ${(data.surveyproperty.sub_malmata == "सार्वजनिक शौचालय") ? 'selected' : ''} value="सार्वजनिक शौचालय">सार्वजनिक शौचालय</option>
                            <option ${(data.surveyproperty.sub_malmata == "सामुदायिक शौचालय") ? 'selected' : ''} value="सामुदायिक शौचालय">सामुदायिक शौचालय</option>
                            <option ${(data.surveyproperty.sub_malmata == "E-शौचालय") ? 'selected' : ''} value="E-शौचालय">E-शौचालय</option>
                        `;
                    }

                    if (data.surveyproperty.malmata_types == "शाळा") {
                        subOptionHtml += `
                            <option ${(data.surveyproperty.sub_malmata == "मैदान आहे") ? 'selected' : ''} value="मैदान आहे">मैदान आहे</option>
                            <option ${(data.surveyproperty.sub_malmata == "मैदान नाही") ? 'selected' : ''} value="मैदान नाही">मैदान नाही</option>
                        `;
                    }

                    if (subOptionHtml == "") {
                        $('#edit_sub_dropdown_container').addClass('d-none');
                    } else {
                        $('#edit_sub_dropdown_container').removeClass('d-none');
                    }
                    $("#editForm select[name='sub_malmata']").html(subOptionHtml);

                    if (data.surveyproperty.type_of_property_transfer ===
                        "accommodation reservation") {

                        $('#editForm #estimatesOne, #technicalSection, #administrativeApproval, #finalBill')
                            .addClass('d-none');
                        $('#filess-uploadss-sectionss').addClass('d-none');

                        if (data.surveyproperty.tdr_documents) {
                            $('#editForm #tdrView')
                                .attr('href', "/storage/" + data.surveyproperty.tdr_documents)
                                .removeClass('d-none');
                        } else {
                            $('#editForm #tdrView').addClass('d-none');
                        }

                        if (data.surveyproperty.conversion_deed) {
                            $('#editForm #conversionDead')
                                .attr('href', "/storage/" + data.surveyproperty.conversion_deed)
                                .removeClass('d-none');
                        } else {
                            $('#editForm #conversionDead').addClass('d-none');
                        }

                        if (data.surveyproperty.oc_cc_doc) {
                            $('#editForm #OcView')
                                .attr('href', "/storage/" + data.surveyproperty.oc_cc_doc)
                                .removeClass('d-none');
                        } else {
                            $('#editForm #OcView').addClass('d-none');
                        }

                        if (
                            data.surveyproperty.tdr_documents ||
                            data.surveyproperty.conversion_deed ||
                            data.surveyproperty.oc_cc_doc
                        ) {
                            $('#edit_files').removeClass('d-none');
                        } else {
                            $('#edit_files').addClass('d-none');
                        }

                    } else if (data.surveyproperty.type_of_property_transfer ===
                        "कु.ब.न.प. द्वारे बांधलेले") {

                        $('#editForm #tdrView, #conversionDead, #OcView').addClass('d-none');
                        $('#edit_files').addClass('d-none');

                        if (data.surveyproperty.estimates) {
                            $('#editForm #estimatesOne')
                                .attr('href', "/storage/" + data.surveyproperty.estimates)
                                .removeClass('d-none');
                        } else {
                            $('#editForm #estimatesOne').addClass('d-none');
                        }

                        if (data.surveyproperty.techinal_section) {
                            $('#editForm #technicalSection')
                                .attr('href', "/storage/" + data.surveyproperty.techinal_section)
                                .removeClass('d-none');
                        } else {
                            $('#editForm #technicalSection').addClass('d-none');
                        }

                        if (data.surveyproperty.administrative_approval) {
                            $('#editForm #administrativeApproval')
                                .attr('href', "/storage/" + data.surveyproperty
                                    .administrative_approval)
                                .removeClass('d-none');
                        } else {
                            $('#editForm #administrativeApproval').addClass('d-none');
                        }

                        if (data.surveyproperty.final_bill) {
                            $('#editForm #finalBill')
                                .attr('href', "/storage/" + data.surveyproperty.final_bill)
                                .removeClass('d-none');
                        } else {
                            $('#editForm #finalBill').addClass('d-none');
                        }

                        if (
                            data.surveyproperty.estimates ||
                            data.surveyproperty.techinal_section ||
                            data.surveyproperty.administrative_approval ||
                            data.surveyproperty.final_bill
                        ) {
                            $('#filess-uploadss-sectionss').removeClass('d-none');
                        } else {
                            $('#filess-uploadss-sectionss').addClass('d-none');
                        }

                    } else {
                        $('#editForm #tdrView, #conversionDead, #OcView, #estimatesOne, #technicalSection, #administrativeApproval, #finalBill')
                            .addClass('d-none');
                        $('#edit_files, #filess-uploadss-sectionss').addClass('d-none');
                    }

                    $("#editForm input[name='edit_model_id']").val(data.surveyproperty.id);
                    $("#editForm select[name='malmata_types']").val(data.surveyproperty
                        .malmata_types);
                    // $("#editForm select[name='sub_malmata']").val(data.surveyproperty.sub_malmata);
                    $("#editForm select[name='ward']").val(data.surveyproperty.ward);
                    $("#editForm input[name='address']").val(data.surveyproperty.address);
                    $("#editForm input[name='survey_no']").val(data.surveyproperty.survey_no);
                    $("#editForm input[name='group_no']").val(data.surveyproperty.group_no);
                    $("#editForm input[name='part_no']").val(data.surveyproperty.part_no);
                    $("#editForm select[name='user']").val(data.surveyproperty.user);
                    $("#editForm select[name='present_condition']").val(data.surveyproperty
                        .present_condition);
                    $("#editForm select[name='is_it_in_use']").val(data.surveyproperty
                        .is_it_in_use);
                    $("#editForm select[name='is_it_rented']").val(data.surveyproperty
                        .is_it_rented);
                    $("#editForm select[name='state_of_affairs']").val(data.surveyproperty
                        .state_of_affairs);
                    $("#editForm select[name='compound_wall']").val(data.surveyproperty
                        .compound_wall);
                    $("#editForm select[name='is_eligible_to_admission']").val(data.surveyproperty
                        .is_eligible_to_admission);
                    $("#editForm input[name='area']").val(data.surveyproperty.area);
                    $("#editForm input[name='length']").val(data.surveyproperty.length);
                    $("#editForm input[name='breadth']").val(data.surveyproperty.breadth);
                    // $("#editForm select[name='type_of_property_transfer']").val(data.surveyproperty.type_of_property_transfer);
                    $("#editForm input[name='reservation_num']").val(data.surveyproperty
                        .reservation_num);
                    $("#editForm select[name='construction_year']").val(data.surveyproperty
                        .construction_year);
                    $("#editForm select[name='rented_has_been_fixed']").val(data.surveyproperty
                        .rented_has_been_fixed);
                    $("#editForm input[name='geo_location']").val(data.surveyproperty.geo_location);
                    $("#editForm input[name='lattitude']").val(data.surveyproperty.lattitude);
                    $("#editForm input[name='longitude']").val(data.surveyproperty.longitude);
                    $("#editForm input[name='other_information']").val(data.surveyproperty
                        .other_information);
                    $("#editForm select[name='type_of_property_transfer']").val(data.surveyproperty
                        .type_of_property_transfer);

                    if (data.surveyproperty.estimates) {
                        $('#editForm #estimatesOne').attr('href', "{{ asset('storage') }}/" + data
                            .surveyproperty.estimates);
                    } else {
                        $('#estimatesOne').attr('href', '#').addClass(
                            'd-none');
                    }

                    if (data.surveyproperty.techinal_section) {
                        $('#editForm #technicalSection').attr('href', "{{ asset('storage') }}/" +
                            data
                            .surveyproperty.techinal_section);
                    } else {
                        $('#technicalSection').attr('href', '#').addClass(
                            'd-none');
                    }

                    if (data.surveyproperty.administrative_approval) {
                        $('#editForm #administrativeApproval').attr('href',
                            "{{ asset('storage') }}/" +
                            data.surveyproperty.administrative_approval);
                    } else {
                        $('#administrativeApproval').attr('href', '#').addClass('d-none');
                    }

                    if (data.surveyproperty.final_bill) {
                        $('#editForm #finalBill').attr('href', "{{ asset('storage') }}/" + data
                            .surveyproperty.final_bill);
                    } else {
                        $('#finalBill').attr('href', '#').addClass('d-none');
                    }

                    if (data.surveyproperty.tdr_documents) {
                        $('#editForm #tdrView').attr('href', "{{ asset('storage') }}/" + data
                            .surveyproperty.tdr_documents);
                    } else {
                        $('#tdrView').attr('href', '#').addClass('d-none');
                    }


                    if (data.surveyproperty.conversion_deed) {
                        $('#editForm #conversionDead').attr('href', "{{ asset('storage') }}/" +
                            data
                            .surveyproperty.conversion_deed);
                    } else {
                        $('#conversionDead').attr('href', '#').addClass('d-none');
                    }

                    if (data.surveyproperty.oc_cc_doc) {
                        $('#editForm #OcView').attr('href', "{{ 'storage' }}/" + data
                            .surveyproperty.oc_cc_doc);
                    } else {
                        $('#OcView').attr('href', '#').addClass('d-none');
                    }

                    if (data.surveyproperty.property_layout) {
                        $('#editForm #propertyLayoutViewFile').attr('href',
                            "{{ asset('storage') }}/" +
                            data.surveyproperty.property_layout);
                    } else {
                        $('#propertyLayoutViewFile').attr('href', '#').addClass('d-none');
                    }

                    if (data.surveyproperty.survey_no_doc) {
                        $('#editForm #surveyNoViewfile').attr('href', "{{ asset('storage') }}/" +
                            data
                            .surveyproperty.survey_no_doc);
                    } else {
                        $('#surveyNoViewfile').attr('href', '#').addClass('d-none');
                    }

                    if (data.surveyproperty.seven_tewelve) {
                        $('#editForm #sevenTewelveViewFile').attr('href',
                            "{{ asset('storage') }}/" +
                            data.surveyproperty.seven_tewelve);
                    } else {
                        $('#sevenTewelveViewFile').attr('href', '#').addClass('d-none');
                    }

                    if (data.surveyproperty.pic_one) {
                        $('#editForm #picOne').attr('href', "{{ asset('storage') }}/" + data
                            .surveyproperty.pic_one);
                    } else {
                        $('#picOne').attr('href', '#').addClass('d-none');
                    }

                    if (data.surveyproperty.pic_two) {
                        $('#editForm #picTwo').attr('href', "{{ asset('storage') }}/" + data
                            .surveyproperty.pic_two);
                    } else {
                        $('#picTwo').attr('href', '#').addClass('d-none');
                    }

                    if (data.surveyproperty.pic_three) {
                        $('#editForm #picThree').attr('href', "{{ asset('storage') }}/" + data
                            .surveyproperty.pic_three);
                    } else {
                        $('#picThree').attr('href', '#').addClass('d-none');
                    }

                    if (data.surveyproperty.pic_four) {
                        $('#editForm #picFour').attr('href', "{{ asset('storage') }}/" + data
                            .surveyproperty.pic_four);
                    } else {
                        $('#picFour').attr('href', '#').addClass('d-none');
                    }

                    if (data.surveyproperty.other_doc) {
                        $('#editForm #otherDoc').attr('href', "{{ asset('storage') }}/" + data
                            .surveyproperty.other_doc);
                    } else {
                        $('#otherDoc').attr('href', '#').addClass('d-none');
                    }
                } else {
                    alert(data.error);
                }
            },
            error: function(error, jqXHR, textStatus, errorThrown) {
                alert("Some thing went wrong");
            },
        });
    });
</script>


<!-- Update -->
<script>
    $(document).ready(function() {
        let clickedAction = 'submit'; // default

        // Capture which submit button is clicked (submit or draft)
        $('[name="action"]').click(function() {
            clickedAction = $(this).val(); // 'submit' or 'draft'
        });

        $("#editForm").submit(function(e) {
            e.preventDefault();
            $("#editSubmit").prop('disabled', true);

            var formdata = new FormData(this);
            formdata.append('_method', 'PUT');
            formdata.append('action', clickedAction); // append action type to send to controller

            var model_id = $('#edit_model_id').val();
            var url = "{{ route('kbmc-proerty-survey.update', ':model_id') }}";

            $.ajax({
                url: url.replace(':model_id', model_id),
                type: 'POST',
                data: formdata,
                contentType: false,
                processData: false,
                success: function(data) {
                    $("#editSubmit").prop('disabled', false);

                    if (!data.error2) {
                        swal("Successful!", data.success, "success").then(() => {
                            window.location.href =
                                '{{ route('kbmc-proerty-survey.index') }}';
                        });
                    } else {
                        swal("Error!", data.error2, "error");
                    }
                },
                statusCode: {
                    422: function(responseObject) {
                        $("#editSubmit").prop('disabled', false);
                        resetErrors();
                        printErrMsg(responseObject.responseJSON.errors);
                    },
                    500: function() {
                        $("#editSubmit").prop('disabled', false);
                        swal("Error occurred!", "Something went wrong. Please try again.",
                            "error");
                    }
                }
            });
        });
    });
</script>


<!-- Delete -->
<script>
    $("#buttons-datatables").on("click", ".rem-element", function(e) {
        e.preventDefault();
        // alert("sejalshukla");
        swal({
                title: "Are you sure to delete this Kbmc Property Survey ?",
                // text: "Make sure if you have filled Vendor details before proceeding further",
                icon: "info",
                buttons: ["Cancel", "Confirm"]
            })
            .then((justTransfer) => {
                if (justTransfer) {
                    var model_id = $(this).attr("data-id");
                    var url = "{{ route('kbmc-proerty-survey.destroy', ':model_id') }}";

                    $.ajax({
                        url: url.replace(':model_id', model_id),
                        type: 'POST',
                        data: {
                            '_method': "DELETE",
                            '_token': "{{ csrf_token() }}"
                        },
                        success: function(data, textStatus, jqXHR) {
                            if (!data.error && !data.error2) {
                                swal("Success!", data.success, "success")
                                    .then((action) => {
                                        window.location.reload();
                                    });
                            } else {
                                if (data.error) {
                                    swal("Error!", data.error, "error");
                                } else {
                                    swal("Error!", data.error2, "error");
                                }
                            }
                        },
                        error: function(error, jqXHR, textStatus, errorThrown) {
                            swal("Error!", "Something went wrong", "error");
                        },
                    });
                }
            });
    });
</script>
{{-- for the add --}}
<script>
    $(document).ready(function() {
        $('body').on('change', '#malmata_types, #edit_malmata_types', function() {
            let malmataType = $(this).val();
            let subOptionHtml = "";
            if (malmataType == "उद्यान") {
                subOptionHtml += `
                    <option value="उद्यान">उद्यान</option>
                    <option value="उद्यान आणि बांधकाम">उद्यान आणि बांधकाम</option>
                `;
            }

            if (malmataType == "शौचालय") {
                subOptionHtml += `
                    <option value="सार्वजनिक शौचालय">सार्वजनिक शौचालय</option>
                    <option value="सामुदायिक शौचालय">सामुदायिक शौचालय</option>
                    <option value="E-शौचालय">E-शौचालय</option>
                `;
            }

            if (malmataType == "शाळा") {
                subOptionHtml += `
                    <option value="मैदान आहे">मैदान आहे</option>
                    <option value="मैदान नाही">मैदान नाही</option>
                `;
            }

            if (subOptionHtml == "") {
                $('#sub_dropdown_container').addClass('d-none');
                $('#edit_sub_dropdown_container').addClass('d-none');
            } else {
                $('#sub_dropdown_container').removeClass('d-none');
                $('#edit_sub_dropdown_container').removeClass('d-none');
            }
            $('#sub_malmata').html(subOptionHtml);
            $('#edit_sub_malmata').html(subOptionHtml);
        });
    })
</script>
{{-- for the edit --}}
<script>
    $(document).ready(function() {
        $('body').on('change', '#malmata_types', function() {
            let malmataType = $(this).val();
            let subOptionHtml = "";

            if (malmataType == "उद्यान") {
                subOptionHtml += `
                    <option value="उद्यान">उद्यान</option>
                    <option value="उद्यान आणि बांधकाम">उद्यान आणि बांधकाम</option>
                `;
            }

            if (malmataType == "शौचालय") {
                subOptionHtml += `
                    <option value="सार्वजनिक शौचालय">सार्वजनिक शौचालय</option>
                    <option value="सामुदायिक शौचालय">सामुदायिक शौचालय</option>
                    <option value="E-शौचालय">E-शौचालय</option>
                `;
            }

            if (malmataType == "शाळा") {
                subOptionHtml += `
                    <option value="मैदान आहे">मैदान आहे</option>
                    <option value="मैदान नाही">मैदान नाही</option>
                `;
            }

            if (subOptionHtml == "") {
                $('#edit_sub_dropdown_container').addClass('d-none');
            } else {
                $('#edit_sub_dropdown_container').removeClass('d-none');
            }
        });

        $('#malmata_types').trigger('change');
    });
</script>

{{-- for the type of property transfer add --}}
<script>
    $(document).ready(function() {
        $('#type_of_property_transfer').on('change', function() {
            var selectedValue = $(this).val();

            if (selectedValue === 'कु.ब.न.प. द्वारे बांधलेले') {
                $('#file-upload-section').slideDown();
            } else {
                $('#file-upload-section').slideUp();
            }

            if (selectedValue == 'accommodation reservation') {
                $('#files-uploads-sections').slideDown();
            } else {
                $('#files-uploads-sections').slideUp();
            }
        })
    })
</script>
{{-- for the type of property transfer edit --}}
<script>
    $(document).ready(function() {
        $('body').on('change', '#edit_type_of_property_transfer', function() {
            var selectedValue = $(this).val();

            if (selectedValue === 'कु.ब.न.प. द्वारे बांधलेले') {
                $('#filess-uploadss-sectionss').removeClass('d-none');
                $('#edit_files').addClass('d-none');
            } else if (selectedValue === 'accommodation reservation') {
                $('#edit_files').removeClass('d-none');
                $('#filess-uploadss-sectionss').addClass('d-none');
            } else {
                $('#edit_files').addClass('d-none');
                $('#filess-uploadss-sectionss').addClass('d-none');
            }
        });
    })
</script>
{{-- For the add  & Edit Area files --}}
<script>
    $(document).ready(function() {

        $('body').on('keyup', '#addlength, #addbreadth', function() {
            let length = $('#addlength').val();
            let breadth = $('#addbreadth').val();

            if (length && breadth) {
                let area = (parseFloat(length) * parseFloat(breadth));
                $('#addarea').val(area);
            } else {
                $('#addarea').val('');
            }
        });

        $('body').on('keyup', '#editlength, #editbreadth', function() {
            let length = $('#editlength').val();
            let breadth = $('#editbreadth').val();

            if (length && breadth) {
                let area = (parseFloat(length) * parseFloat(breadth));
                $('#editarea').val(area);
            } else {
                $('#editarea').val('');
            }
        });

    });
</script>
{{-- for the add --}}
<script>
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError, {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }

    function showPosition(position) {
        let lat = position.coords.latitude;
        let lon = position.coords.longitude;

        document.getElementById("lattitude").value = lat;
        document.getElementById("longitude").value = lon;

        addAddress(lat, lon);
    }

    function addAddress(lat, lon) {
        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`)
            .then(response => response.json())
            .then(data => {
                if (data && data.display_name) {
                    document.getElementById("geo_location").value = data.display_name;
                }
            })
            .catch(err => console.error("Error fetching address:", err));
    }

    function addAddressFromCoords() {
        let lat = document.getElementById("lattitude").value;
        let lon = document.getElementById("longitude").value;
        addAddress(lat, lon);
    }

    function showError(error) {
        switch (error.code) {
            case error.PERMISSION_DENIED:
                alert("Permission denied for location.");
                break;
            case error.POSITION_UNAVAILABLE:
                alert("Location unavailable.");
                break;
            case error.TIMEOUT:
                alert("Request timed out.");
                break;
            default:
                alert("Unknown error occurred.");
        }
    }
</script>
{{-- for the edit --}}
<script>
    function getLocationEdit() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPositionEdit, showErrorEdit, {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }

    function showPositionEdit(position) {
        let lat = position.coords.latitude;
        let lon = position.coords.longitude;

        document.getElementById("editlattitude").value = lat;
        document.getElementById("editlongitude").value = lon;

        updateAddress(lat, lon);
    }

    function updateAddress(lat, lon) {
        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`)
            .then(response => response.json())
            .then(data => {
                if (data && data.display_name) {
                    document.getElementById("editgeo_location").value = data.display_name;
                }
            })
            .catch(err => console.error("Error fetching address:", err));
    }

    function updateAddressFromCoords() {
        let lat = document.getElementById("editlattitude").value;
        let lon = document.getElementById("editlongitude").value;

        updateAddress(lat, lon);
    }

    function showErrorEdit(error) {
        switch (error.code) {
            case error.PERMISSION_DENIED:
                alert("Permission denied for location.");
                break;
            case error.POSITION_UNAVAILABLE:
                alert("Location unavailable.");
                break;
            case error.TIMEOUT:
                alert("Request timed out.");
                break;
            default:
                alert("Unknown error occurred.");
        }
    }
</script>
