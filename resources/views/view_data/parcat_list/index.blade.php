@extends('layout.backend')
@section('title', 'Participant Category List')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('parcat_list') }}" style="color: black">Participant Category ID</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Participant Category ID List</strong>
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
                        Participant Category ID List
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
                                    <div class="col-md-5">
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
                                            <label for="filter_participant">Participant Name</label><span
                                                style="color:red;">*</span><br>
                                            <input type="text" class="form-control" id="filter_participant"
                                                name="filter_participant" placeholder="Participant Name" autocomplete="off">
                                        </div>

                                        <div class="form-group">
                                            <label for="filter_register_id">Register Number</label><span
                                                style="color:red;">*</span><br>
                                            <input type="text" class="form-control" id="register_num" name="register_num"
                                                placeholder="Register Number" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <div class="form-group">
                                                <label for="filter_comptype">Competition Type</label><span
                                                    style="color:red;">*</span><br>
                                                <select name="filter_comptype" id="filter_comptype" class="form-control">
                                                    <option></option>
                                                    @foreach ($competition_type as $cty)
                                                        <option value={{ $cty->comptype_id }}>
                                                            {{ $cty->comtype_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="filter_category">Category Name</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_category" id="filter_category" class="form-control">
                                                <option></option>
                                                @foreach ($category as $cy)
                                                    <option value={{ $cy->category_id }}>
                                                        {{ $cy->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="filter_roundtype">Round Type</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_roundtype" id="filter_roundtype" class="form-control">
                                                <option></option>
                                                @foreach ($round_type as $rty)
                                                    <option value={{ $rty->roundtype_id }}>
                                                        {{ $rty->roundtype_name }}
                                                    </option>
                                                @endforeach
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
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="pcidTable" class="table  table-striped table-bordered table-hover"
                                    style="display: none;">
                                    <thead>
                                        <tr>
                                            <th>Register ID</th>
                                            <th>Participant Category ID</th>
                                            <th>Participant Name</th>
                                            <th>Conductor Main ID
                                            <th>Conductor Sub ID </th>
                                            <th>Category</th>
                                            <th>Round Type</th>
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

            $('select[name=filter_category]').select2({
                placeholder: 'Choose Category',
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
        });

        var table = null

        function loadTable() {
            $("#pcidTable").show();
            $('#generate_btn').prop('hidden', false);

            if (!table) {
                table = $("#pcidTable").DataTable({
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
                    ],
                    dom: '<"top"l>rt<"bottom"ip><"clear">',
                    ajax: {
                        "url": "/datatable/parcat_list",
                        "type": "POST",
                        data: function(d) {
                            d.filter_comp = $('#filter_competition').val();
                            d.filter_participant = $('#filter_participant').val();
                            d.filter_registerid = $('#register_num').val();
                            d.filter_category = $('#filter_category').val();
                            d.filter_roundtype = $('#filter_roundtype').val();
                            d.filter_comptype = $('#filter_comptype').val();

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
                    }],
                    columns: [{
                            data: 'register_id',
                            name: 'register_id',
                        }, {
                            data: 'parcat_id',
                            name: 'parcat_id',
                        }, {
                            data: null,
                            name: 'participant_id',
                            render: function(data, type, full, meta) {
                                return full.participant_name + " (" + full.participant_id + ")";
                            }
                        }, {
                            data: null,
                            name: 'conductor_main_id',
                            render: function(data, type, full, meta) {
                                if (full.conductor_main_name) {
                                    return full.conductor_main_name + " (" + full.conductor_main_id + ")";
                                } else {
                                    return ' ';
                                }
                            }
                        }, {
                            data: null,
                            name: 'conductor_sub_id',
                            render: function(data, type, full, meta) {
                                if (full.conductor_sub_name) {
                                    return full.conductor_sub_name + " (" + full.conductor_sub_id + ")";
                                } else {
                                    return '';
                                }
                            }
                        },
                        {
                            data: null,
                            name: 'category_name',
                            render: function(data, type, full, meta) {
                                if (full.category_name && full.category_id) {
                                    return full.category_name + " (" + full.category_id + ")";
                                } else {
                                    return ' '
                                }
                            }
                        },
                        {
                            data: null,
                            name: 'roundtype_name',
                            render: function(data, type, full, meta) {
                                return full.roundtype_name + " (" + full.roundtype_id + ")";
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
                $('#pcidTable').show();
                table.ajax.reload();
            }


        });
    </script>
@endsection
