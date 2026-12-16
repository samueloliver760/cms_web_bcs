@extends('layout.backend')
@section('title', 'Awarding')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('awarding') }}" style="color: black">Awarding</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Awarding List</strong>
                </li>
            </ol>
        </div>
    </div>

    <div class="row row-card-pf">
        <div class="col-xs-12">
            <div class="card-pf card-pf-accented card-pf-view">
                <div class="card-pf-heading">
                    <h1>
                        <span class="pficon pficon-category"></span>
                        Awarding List
                    </h1>
                </div>

                <div class="card-pf-body">
                    <div class="row">
                        <p>&nbsp;</p>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <form id="filter_data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="filter_competition">Competition Name</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_competition" id="filter_competition" class="form-control">
                                                <option></option>
                                                @foreach ($competition as $cpt)
                                                    <option value={{ $cpt->competition_id }}>
                                                        {{ $cpt->competition_fullname }} ({{ $cpt->competition_slug }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="filter_comptype">Competition Type</label><br>
                                            <select name="filter_comptype" id="filter_comptype" class="form-control">
                                                <option></option>
                                                <option value="Solo">Solo Singing Competition</option>
                                                <option value="Choir">Choir Competition</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="filter_roundtype">Round Type</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_roundtype" id="filter_roundtype" class="form-control">
                                                <option></option>
                                                @foreach ($round_types as $rt)
                                                    <option value={{ $rt->roundtype_id }}>
                                                        {{ $rt->roundtype_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="filter_session">Session</label><br>
                                            <select name="filter_session[]" id="filter_session" class="form-control"
                                                multiple>
                                                <option></option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3"
                                        style="display: flex; text-align: left; margin: 20px 0px; gap: 20px;">
                                        <button type="submit" class="btn btn-success pull-right" id="btnSave">
                                            <i class="fa fa-check"></i>&nbsp;&nbsp;&nbsp;Apply Filter
                                        </button>
                                        <button class="btn btn-primary pull-right" id="btnGeneratePPT">
                                            Generate PPT
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="awardingTable" class="table  table-striped table-bordered table-hover"
                                    style="display: none;">
                                    <thead>
                                        <tr>
                                            <th>Competition Slug</th>
                                            <th>Calling Order</th>
                                            <th>Participant Name</th>
                                            <th>Conductor</th>
                                            <th>From</th>
                                            <th>Category</th>
                                            <th>Competition Type</th>
                                            <th>Final Score</th>
                                            <th>Medal</th>
                                            <th>Is Winner of Category</th>
                                            <th>Is Champion of Category</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('select[name=filter_competition]').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            });

            $('select[id=filter_session]').select2({
                placeholder: 'Choose Session',
                allowClear: true,
            });

            $('select[name=filter_roundtype]').select2({
                placeholder: 'Choose Round Type',
                allowClear: true,
            });

            $('select[name=filter_comptype]').select2({
                placeholder: 'Choose Competition Type',
                allowClear: true,
            });

            $('select[name=selected_file]').select2({
                placeholder: 'Choose File',
                allowClear: true,
            });
            $('select[name=selected_base]').select2({
                placeholder: 'Choose Base Screen',
                allowClear: true,
            });
            $('select[name=gold_bg]').select2({
                placeholder: 'Choose Gold Screen',
                allowClear: true,
            });
            $('select[name=silver_bg').select2({
                placeholder: 'Choose Silver Screen',
                allowClear: true,
            });
            $('select[name=bronze_bg').select2({
                placeholder: 'Choose Bronze Screen',
                allowClear: true,
            });
            $('select[name=successful_bg').select2({
                placeholder: 'Choose Successful Screen',
                allowClear: true,
            });
        });

        var table = null;

        function loadTable() {
            $("#awardingTable").show();
            $('#generate_btn').prop('hidden', false);

            if (!table) {
                table = $("#awardingTable").DataTable({
                    autoWidth: false,
                    processing: true,
                    serverSide: true,
                    stateSave: true,
                    stateDuration: 5,
                    lengthMenu: [
                        [50, 100, -1],
                        [50, 100, "All"]
                    ],
                    pageLength: 50,
                    order: [
                        [0, 'asc'],
                        [1, 'asc'],
                        [7, 'asc']
                    ],
                    dom: '<"top"l>rt<"bottom"ip><"clear">',
                    ajax: {
                        "url": "/datatable/awarding",
                        "type": "POST",
                        data: function(d) {
                            d.filter_comp = $('#filter_competition').val();
                            d.filter_comptype = $('#filter_comptype').val();
                            d.filter_roundtype = $('#filter_roundtype').val();
                            d.filter_session = $('#filter_session').val();
                        },

                        dataSrc: function(json) {
                            return json.data;
                        },
                        error: function(xhr, error, code) {
                            console.log('Datatable ajax error: ', error, code);
                        }
                    },
                    columnDefs: [{
                        targets: 0,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 1,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 2,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 3,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 4,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 5,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 6,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 7,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 8,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 9,
                        className: 'vertical-align-middle dt-head-center dt-body-center'
                    }, {
                        targets: 10,
                        className: 'vertical-align-middle dt-head-center dt-body-center'
                    }],
                    columns: [{
                            data: 'competition_slug',
                            name: 'competition_slug',
                        },
                        {
                            data: 'participant_order',
                            name: 'participant_order',
                        },
                        {
                            data: 'participant_name',
                            name: 'participant_name',
                        },
                        {
                            data: '',
                            name: 'conductor',
                            render: function(data, type, full, meta) {
                                if (full.conductor1 && full.conductor2) {
                                    return full.conductor1 + '/' + full.conductor2
                                } else if (full.conductor2 == null) {
                                    return full.conductor1
                                } else {
                                    return ' '
                                }
                            }
                        },
                        {
                            data: null,
                            name: 'city_name',
                            render: function(data, type, full, meta) {
                                if (full.city_name && full.province_name && full.country_name) {
                                    return full.city_name + ', ' + full.province_name + ' - ' + full
                                        .country_name

                                } else if (full.province_name == null && full.country_name != null && full
                                    .city_name != null) {
                                    return full.city_name + ' - ' + full.country_name
                                } else if (full.province_name == null && full.country_name == null) {
                                    return full.city_name
                                }

                            }
                        },
                        {
                            data: 'category_name',
                            name: 'category_name',
                        },
                        {
                            data: null,
                            name: 'comtype_name',
                            render: function(data, type, full, meta) {
                                return full.comtype_name + ' (' + full.roundtype_name + ')'
                            }
                        },
                        {
                            data: 'final_score',
                            name: 'final_score',
                        },
                        {
                            data: 'medal_name',
                            name: 'medal_name',
                        },
                        {
                            data: 'is_woc',
                            name: 'is_woc',
                            render: function(data, type, full, meta) {
                                if (full.is_woc == false && full.roundtype_id === 'RT-0001') {
                                    return '<span class="label label-danger">No</span>';
                                } else if (full.is_woc == true && full.roundtype_id === 'RT-0001')
                                    return '<span class="label label-success">Yes</span>';
                                else {
                                    return ' ';
                                }
                            }
                        },
                        {
                            data: 'is_coc',
                            name: 'is_coc',
                            render: function(data, type, full, meta) {
                                if (full.is_coc == false && full.roundtype_id === 'RT-0003') {
                                    return '<span class="label label-danger">No</span>';
                                } else if (full.is_coc == true && full.roundtype_id === 'RT-0003')
                                    return '<span class="label label-success">Yes</span>';
                                else {
                                    return ' ';
                                }
                            }
                        }
                    ]
                });
            } else {
                table.ajax.reload();
            }
        }


        $('#filter_data').on('submit', function(e) {
            e.preventDefault();

            if (!table) {
                loadTable();
            } else {
                $('#awardingTable').show();
                table.ajax.reload();
            }

        });

        $('#filter_competition').on('change', function() {
            let competition_id = $('#filter_competition').val();

            $('#filter_session').empty();
            $('#filter_session').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getSession/' + competition_id,
                type: 'GET',
                success: function(response) {

                    $('#filter_session').empty();
                    $('#filter_session').append('<option value="">Select Schedule</option>');

                    $.each(response, function(index, schedule) {
                        $('#filter_session').append(
                            '<option value="' + schedule.eventschedule_id + '">' +
                            schedule.schedule_name + ' - ' + schedule.schedule_desc +
                            '</option>'
                        );
                    });
                }
            });
        })

        var _generateFile = function() {
            const competition = $('#filter_competition').val();
            const comptype = $('#filter_comptype').val();
            const file_name = $('#file_dropdown').val();
            const base = $('#selected_base').val();
            const gold = $('#gold_bg').val();
            const silver = $('#silver_bg').val();
            const bronze = $('#bronze_bg').val();
            const successful = $('#successful_bg').val();

            const params = new URLSearchParams();

            params.append('filter_comp', competition);
            params.append('filter_comptype', comptype);

            if (String(file_name).toLowerCase().includes("medali")) {
                params.append('file_dropdown', file_name);
                params.append('selected_base', base);
                params.append('gold_bg', gold);
                params.append('silver_bg', silver);
                params.append('bronze_bg', bronze);
                params.append('successful_bg', successful)
            } else {
                params.append('file_dropdown', file_name);
                params.append('selected_base', base);
            }


            const apiUrl = `/api/awarding?${params.toString()}`;

            window.location.href = apiUrl;
        }

        document.getElementById('btnGeneratePPT').addEventListener('click', function() {
            swal.fire({
                title: 'Choose the templete and base screen below to continue !',
                html: `
                    <div class="form-group">
                        <label for="file_dropdown">Templete for Awarding</label><span
                            style="color:red;">*</span><br>
                        <select name="selected_file" id="file_dropdown" class="form-control">
                            <option value=""></option>

                            @foreach ($fileNames as $file)
                                <option value="{{ $file }}">{{ $file }}</option>
                            @endforeach
                        </select>
                    </div>
                        <div class="form-group">
                            <label for="file_dropdown">Base Screen</label><span
                                style="color:red;">*</span><br>
                            <select name="selected_base" id="selected_base" class="form-control">
                                <option value=""></option>

                                @foreach ($baseNames as $img)
                                    <option value="{{ $img }}">{{ $img }}</option>
                                @endforeach

                            </select>
                        </div>s
                        <div class="form-group">
                            <label for="file_dropdown">Gold Screen</label><span
                                style="color:red;">*</span><br>
                            <select name="gold_bg" id="gold_bg" class="form-control">
                                <option value=""></option>

                                @foreach ($goldBG as $gbg)
                                    <option value="{{ $gbg }}">{{ $gbg }}</option>
                                @endforeach

                            </select>
                        </div>
                        <div class="form-group">
                            <label for="file_dropdown">Silver Screen</label><span
                                style="color:red;">*</span><br>
                            <select name="silver_bg" id="silver_bg" class="form-control">
                                <option value=""></option>

                                @foreach ($silverBG as $sbg)
                                    <option value="{{ $sbg }}">{{ $sbg }}</option>
                                @endforeach

                            </select>
                        </div>
                        <div class="form-group">
                            <label for="file_dropdown">Bronze Screen</label><span
                                style="color:red;">*</span><br>
                            <select name="bronze_bg" id="bronze_bg" class="form-control">
                                <option value=""></option>

                                @foreach ($bronzeBG as $bbg)
                                    <option value="{{ $bbg }}">{{ $bbg }}</option>
                                @endforeach

                            </select>
                        </div>
                        <div class="form-group">
                            <label for="file_dropdown">Successful Screen</label><span
                                style="color:red;">*</span><br>
                            <select name="successful_bg" id="successful_bg" class="form-control">
                                <option value=""></option>

                                @foreach ($successfulBG as $sfbg)
                                    <option value="{{ $sfbg }}">{{ $sfbg }}</option>
                                @endforeach

                            </select>
                        </div>
                `,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    _generateFile();
                }
            });
        });

        $('#file_dropdown').on('change', function() {
            const value = $(this).val();

            console.log(value);
            if (value != 'CT-0002') {
                $('#cond_list').prop('hidden', false);
            } else {
                $('#cond_list').prop('hidden', true);
            }
        });
    </script>
@endsection
