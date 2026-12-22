@extends('layout.backend')
@section('title', 'Ceremony Slide Song - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('ceremonyslide_song') }}" style="color: black">Ceremony Slide Song</a>
                </li>
                <li class="active">
                    <strong>Edit Data</strong>
                </li>
            </ol>
        </div>
    </div>
    <div class="row row-cards-pf">
        <div class="col-xs-12">
            <div class="card-pf card-pf-accented card-pf-view">
                <div class="card-pf-heading">
                    <h1>
                        Edit Data
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <input type="hidden" name="ceremonyslide_song_id"
                            value="{{ $ceremonyslide_song->ceremony_sp_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_list">Competition Name</label><br>
                                    <select name="competition_list" id="competition_list" class="form-control" disabled>
                                        <option>{{ $competition->competition_slug }} -
                                            {{ $competition->competition_fullname }}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="schedule_list">Schedule Name</label><br>
                                    <select name="schedule_list" id="schedule_list" class="form-control" disabled>
                                        <option>{{ $competition->schedule_name }}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="choir_text">Choir Name</label>
                                    <input type="text" class="form-control" id="choir_text" name="choir_text"
                                        placeholder="Choir Name" value="{{ $competition->choir_name }}" autocomplete="off"
                                        disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="song_title">Song Title<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="song_title" name="song_title"
                                        placeholder="Song Title" value="{{ $ceremonyslide_song->song_title }}"
                                        autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="song_composer">Song Composer</label>
                                    <input type="text" class="form-control" id="song_composer" name="song_composer"
                                        placeholder="Song Composer" value="{{ $ceremonyslide_song->song_composer }}"
                                        autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="song_order">Song Order<span style="color:red;">*</span></label>
                                    <input type="number" class="form-control" id="song_order" name="song_order"
                                        placeholder="Song Order" value="{{ $ceremonyslide_song->song_order }}"
                                        autocomplete="off" min="1">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('ceremonyslide_song') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="editCS()">
                                    <i class="fa fa-check"></i>&nbsp;&nbsp;&nbsp;Submit Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        var editCS = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=ceremonyslide_song_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/ceremonyslide_song/" + recordID, formData, settings)
                .then(function(response) {
                    if (response.data.status == 1) {
                        swal.fire({
                            icon: "success",
                            title: 'Success',
                            text: 'Selected data has been edited !',
                            confirmButtonText: 'Ok'
                        }).then(function() {
                            window.location.replace(response.data.intended_url);
                        });
                    } else {
                        swal.fire({
                            icon: 'error',
                            title: "Error !",
                            text: response.data.message,
                        });
                    }

                    $("#btnSave").removeAttr('disabled');
                })
                .catch(function(error) {
                    if (error.response) {
                        switch (error.response.status) {
                            case 422:
                                Swal.fire({
                                    icon: 'error',
                                    title: "Error !",
                                    text: "Failed form validation. Please check your input",
                                });

                                break;
                            case 500:
                                Swal.fire({
                                    icon: 'error',
                                    title: "Error !",
                                    text: "Something went wrong",
                                });
                                break;
                            default:
                                Swal.fire({
                                    icon: 'error',
                                    title: "Error !",
                                    text: "Failed form validation. Please check your input",
                                });
                                break;
                        }
                    } else {
                        swal.fire({
                            icon: 'error',
                            title: "Network Error",
                            text: 'Could not connect to server',
                        });
                    }
                    $("#btnSave").removeAttr('disabled');
                });
        };
    </script>
@endsection
