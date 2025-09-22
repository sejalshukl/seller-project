<x-admin.layout>
    <x-slot name="title">Kbmc Submitted Survey</x-slot>
    <x-slot name="heading">Kbmc Submitted Survey</x-slot>
    {{-- <x-slot name="subheading">Test</x-slot> --}}




            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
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
                                            <th>State Of Affairs/सध्यस्थिति</th>
                                            <th>Compound Wall/कंपाऊंड वॉल आहे का?</th>
                                            <th>Is Eligible To Admission/योग्य प्रवेश उपलब्ध आहे का?</th>
                                            <th>Area/क्षेत्रफळ</th>
                                            <th>Type Of Property Transfer/मालमत्ता हस्तांतरित प्रकार</th>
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
                                                <td>{{$surveypropertys->ward}}</td>
                                                <td>{{$surveypropertys->address}}</td>
                                                <td>{{$surveypropertys->survey_no}}</td>
                                                <td>{{$surveypropertys->group_no}}</td>
                                                <td>{{$surveypropertys->part_no}}</td>
                                                <td>{{$surveypropertys->state_of_affairs}}</td>
                                                <td>{{$surveypropertys->compound_wall}}</td>
                                                <td>{{$surveypropertys->is_eligible_to_admission}}</td>
                                                <td>{{$surveypropertys->area}}</td>
                                                <td>{{$surveypropertys->type_of_property_transfer}}</td>
                                                <td>{{$surveypropertys->construction_year}}</td>
                                                <td>{{$surveypropertys->geo_location}}</td>
                                                <td>{{$surveypropertys->other_information}}</td>
                                                <td>
                                                    <button class="btn btn-success view-element px-3 py-2" title="View vehicles" data-id="{{ $surveypropertys->id }}">
                                                    <i data-feather="eye"  data-id="{{ $surveypropertys->id }}"  data-bs-toggle="modal" data-bs-target=".propertyModel"></i>View</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
                        </div>
                    </div>
                </div>
            </div>


                <div class="modal fade propertyModel" tabindex="-1" role="dialog" aria-labelledby="propertyModelLabel" aria-hidden="true">
                 <div class="modal-dialog modal-xl">
                   <div class="modal-content">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title" id="propertyModelLabel">Kbmc Property Survey</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body" id="stockData">
                            <div id="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            {{-- <th>Sr No.</th> --}}
                                            <th>Malmata Types/मालमत्ता प्रकार</th>
                                            <th>Ward/वॉर्ड</th>
                                            <th>Address/पत्ता</th>
                                            <th>Survey Number/सर्वे क्र</th>
                                            <th>Group Number/गट क्र</th>
                                            <th>Part Number/हिस्सा क्र</th>
                                            <th>State Of Affairs/सध्यस्थिति</th>
                                            <th>Compound Wall/कंपाऊंड वॉल आहे का?</th>
                                        </tr>
                                    </thead>
                                    <tbody id="PropertyInformationModel">
                                    </tbody>
                                </table>
                            </div>
                             <div id="additional-info-table" class="mt-4">
                                    <h5 class="modal-title" id="vehicalModelLabel">Kbmc Property Survey</h5>

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Is Eligible To Admission/योग्य प्रवेश उपलब्ध आहे का?</th>
                                            <th>Area/क्षेत्रफळ</th>
                                            <th>Type Of Property Transfer/मालमत्ता हस्तांतरित प्रकार</th>
                                            <th>Construction Year/बांधकाम वर्ष</th>
                                            <th>Geo Locaton</th>
                                            <th>Other Information/इतर माहिती</th>
                                        </tr>
                                    </thead>
                                    <tbody id="PropertyInformaticsModel">
                                    </tbody>
                                </table>
                            </div>
                             <div id="additional-info-table" class="mt-4">
                                    <h5 class="modal-title" id="vehicalModelLabel">Kbmc Property Survey(Image Documents)</h5>

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Property Layout/मालमत्ता लेआउट</th>
                                            <th>Survey Number Doc/सर्वे क्र</th>
                                            <th>7/12 / ७/१२</th>
                                            <th>Photo 1 </th>
                                            <th>Photo 2</th>
                                            <th>Photo 3</th>
                                            <th>Photo 4</th>
                                            <th>Other Documents</th>
                                            {{-- <th>Oc-Cc file</th>
                                            <th>Conversion Deed</th>
                                            <th>TDR Documents</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody id="PropertyInformaticsStatsModel">
                                    </tbody>
                                </table>
                            </div>
                             <div id="additional-info-table" class="mt-4">
                                    <h5 class="modal-title" id="vehicalModelLabel">Kbmc Property Survey(Image Documents)</h5>

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Oc-Cc Document</th>
                                            <th>Conversion Deed</th>
                                            <th>Tdr Documents</th>
                                            <th>Estimation</th>
                                            <th>Technical Sanction</th>
                                            <th>Administrative Approval</th>
                                            <th>Final Bill</th>
                                            {{-- <th>Oc-Cc file</th>
                                            <th>Conversion Deed</th>
                                            <th>TDR Documents</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody id="PropertyInformaticsStaticssModel">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



   <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

        <script>
        $('body').on('click', '.view-element', function(){
            var model_id = $(this).attr("data-id");
            var url = "{{ route('kbmc-proerty-survey.show', ':model_id') }}";

            $.ajax({
                url: url.replace(':model_id', model_id),
                type: 'GET',
                data: {
                    newMaterialRequest: 'new'
                },
                beforeSend: function() {
                    $('#preloader').css('opacity', '0.5');
                    $('#preloader').css('visibility', 'visible');
                },
                success: function(data, textStatus, jqXHR) {
                    if (!data.error) {
                        // First Table HTML for Main Data
                        let mainDataHtml = `

                            <tr>
                                <td>${data.surveyproperty.malmata_types}</td>
                                <td>${data.surveyproperty.ward}</td>
                                <td>${data.surveyproperty.address}</td>
                                <td>${data.surveyproperty.survey_no}</td>
                                <td>${data.surveyproperty.group_no}</td>
                                <td>${data.surveyproperty.part_no}</td>
                                <td>${data.surveyproperty.state_of_affairs ?? 'NA'}</td>
                                <td>${data.surveyproperty.compound_wall}</td>
                            </tr>
                        `;
                        $('#PropertyInformationModel').html(mainDataHtml);

                        // Second Table HTML for Additional Details

                    let additionalDetailsHtml = `
                        <tr>
                            <td>${data.surveyproperty.is_eligible_to_admission}</td>
                            <td>${data.surveyproperty.area}</td>
                            <td>${data.surveyproperty.type_of_property_transfer}</td>
                            <td>${data.surveyproperty.construction_year}</td>
                            <td>${data.surveyproperty.geo_location}</td>
                            <td>${data.surveyproperty.other_information}</td>
                        </tr>
                    `;

                    $('#PropertyInformaticsModel').html(additionalDetailsHtml);

                     let additionalInfoDetailsHtml = `
                        <tr>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.property_layout ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.survey_no_doc ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.seven_tewelve ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.pic_one ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.pic_two ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.pic_three ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.pic_four ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.other_doc ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                        </tr>
                    `;

                    $('#PropertyInformaticsStatsModel').html(additionalInfoDetailsHtml);

                      let additionalInfoStatsDetailsHtml = `
                        <tr>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.oc_cc_doc ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.conversion_deed ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.tdr_documents ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.estimates ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.techinal_section ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.administrative_approval?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>
                            <td><a href="{{ asset('storage/') }}/${data.surveyproperty.final_bill ?? 'N/A'}" target="_blank" class="view-docs">View Docs</a></td>

                        </tr>
                    `;

                    $('#PropertyInformaticsStaticssModel').html(additionalInfoStatsDetailsHtml);

                    } else {
                        swal("Error!", data.error, "error");
                    }
                },
                error: function(error, jqXHR, textStatus, errorThrown) {
                    swal("Error!", "Something went wrong", "error");
                },
                complete: function() {
                    $('#preloader').css('opacity', '0');
                    $('#preloader').css('visibility', 'hidden');
                },
            });
        });
    </script>

  </x-admin.layout>

