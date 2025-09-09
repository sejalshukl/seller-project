<x-admin.layout>
    <x-slot name="title">Kbmc Draft Survey</x-slot>
    <x-slot name="heading">Kbmc Draft Survey</x-slot>
    {{-- <x-slot name="subheading">Test</x-slot> --}}




    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                {{-- @can('kbmc-proerty-survey.create')
                    <div class="card-header">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="">
                                    <button id="addToTable" class="btn btn-primary">Add <i class="fa fa-plus"></i></button>
                                    <button id="btnCancel" class="btn btn-danger" style="display:none;">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endcan --}}
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="buttons-datatables" class="table table-bordered nowrap align-middle" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Malmata Types/मालमत्ता प्रकार</th>
                                    <th>Ward/वॉर्ड</th>
                                    <th>Address/पत्ता</th>
                                    <th>Survey Number/सर्वे क्र</th>
                                    <th>Group Number/गट क्र</th>
                                    <th>Part Number/हिस्सा क्र</th>
                                    {{-- <th>State Of Affairs/सध्यस्थिति</th> --}}
                                    <th>Compound Wall/कंपाऊंड वॉल आहे का?</th>
                                    <th>Is Eligible To Admission/योग्य प्रवेश उपलब्ध आहे का?</th>
                                    <th>Area/क्षेत्रफळ</th>
                                    <th>Type Of Property Transfer/मालमत्ता हस्तांतरित प्रकार</th>
                                    <th>Reservation No/आरक्षण क्रमांक</th>
                                    <th>Construction Year/बांधकाम वर्ष</th>
                                    <th>Geo Locaton</th>
                                    <th>Other Information/इतर माहिती</th>
                                    {{-- <th>Action</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($surveyproperty as $surveypropertys)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $surveypropertys->malmata_types }}</td>
                                        <td>{{$surveypropertys->ward}}</td>
                                        <td>{{$surveypropertys->address}}</td>
                                        <td>{{$surveypropertys->survey_no}}</td>
                                        <td>{{$surveypropertys->group_no}}</td>
                                        <td>{{$surveypropertys->part_no}}</td>
                                        {{-- <td>{{$surveypropertys->state_of_affairs}}</td> --}}
                                        <td>{{$surveypropertys->compound_wall}}</td>
                                        <td>{{$surveypropertys->is_eligible_to_admission}}</td>
                                        <td>{{$surveypropertys->area}}</td>
                                        <td>{{$surveypropertys->type_of_property_transfer}}</td>
                                        <td>{{ $surveypropertys->reservation_num }}</td>
                                        <td>{{$surveypropertys->construction_year}}</td>
                                        <td>{{$surveypropertys->geo_location}}</td>
                                        <td>{{$surveypropertys->other_information}}</td>
                                        {{-- <td>{{$surveypropertys->property_layout}}</td>
                                        <td>{{$surveypropertys->survey_no_doc}}</td>
                                        <td>{{$surveypropertys->seven_tewelve}}</td>
                                        <td>{{$surveypropertys->estimates}}</td>
                                        <td>{{$surveypropertys->techinal_section}}</td>
                                        <td>{{$surveypropertys->administrative_approval}}</td>
                                        <td>{{$surveypropertys->final_bill}}</td> --}}
                                        {{-- <td>{{Str::limit($datewiseworks->current_date,10)}}</td> --}}
                                        {{-- <td><p title="{{$datewiseworks->work_details}}">{{Str::limit($datewiseworks->work_details,10)}}</p></td> --}}
                                        {{-- <td>

                                        </td> --}}
                                    </tr>
                                @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>



</x-admin.layout>

