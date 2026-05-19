@extends('layouts.app', ['title' => 'New MediSwift', 'activePage' => 'mediswift'])

@section('content')
<div class="row py-4">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-custom shadow-custom border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">Add New MediSwift</h6>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="row">
                        <fieldset class="col">
                            @if (count($errors))
                                <div class="alert alert-danger">
                                    <strong>Whoops!</strong> There are some problems with your input.<br>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if (session('success'))
                                <div class="alert alert-success"><strong>Success!</strong> {{ session('success') }}</div>
                            @endif
                            <div class="row">
                                <div class="col">
                                    <a class="btn bg-gradient-custom" href="{{ route('mediswift') }}">
                                        <i class="material-icons">arrow_back</i> MediSwift List</a>
                                </div>
                            </div>
                            <form class="row" action="" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-4 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Hospital Name</label>
                                        <input type="text" class="form-control" name="hospital_name" value="{{ old('hospital_name') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-4 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Emergency Phone</label>
                                        <input type="number" class="form-control" name="emergency_phone" value="{{ old('emergency_phone') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-4 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Hospital Email</label>
                                        <input type="email" class="form-control" name="hospital_email" value="{{ old('hospital_email') }}">
                                    </div>
                                </div>
                                <div class="col-md-6 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Team Name</label>
                                        <input type="text" class="form-control" name="team_name" value="{{ old('team_name') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Team Member Phone</label>
                                        <input type="number" class="form-control" name="team_phone" value="{{ old('team_phone') }}">
                                    </div>
                                </div>
                                <div class="col-md-4 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">State of Service</label>
                                        <select class="form-control" name="state" id="state" required>
                                            <option value="">- - - Select State - - -</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->id }}" @selected($state->id == old('state '))>{{ $state->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">LGA</label>
                                        <select class="form-control" name="lga" id="lga" required>
                                            <option value="">- - - Select LGA - - -</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">LCDA</label>
                                        <select class="form-control" name="lcda" value="{{ old('lcda') }}" id="lcda" required>
                                            <option value="">- - - Select LCDA - - -</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Hospital Address</label>
                                        <input type="text" class="form-control" name="address" value="{{ old('address') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-12 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Upload Agreement</label>
                                        <input type="file" class="form-control" name="agreement">
                                    </div>
                                </div>
                                <div class="col-md-12 my-2">
                                    <div class="input-remit">
                                        <button type="submit" class="btn bg-gradient-custom w-100">Save</button>
                                    </div>
                                </div>
                            </form>
                        </fieldset>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="image_add" style="display: none;">
    <div class="row mt-4">
        <div class="col-2 text-center">
            <img src="{{ asset('img/placeholder.png') }}" class="img-fluid" style="max-height: 50px;" alt="">
        </div>
        <div class="col-7">
            <div class="input-remit">
                <input type="file" class="form-control imageUpload" id="image" name="vehicle_image[]">
            </div>
        </div>
        <div class="col-2">
            <a class="btn btn-sm btn-link remove_field text-danger" href="#">Remove Image</a>
        </div>
    </div>
</div>
<input type="hidden" value="{{ url('/cities') }}" id="city_url">
<input type="hidden" value="{{ url('/lcdas') }}" id="lcda_url">
@endsection

@push('custom-scripts')
    <script>
        $(document).ready(function() {
            $('#state').on('change', function() {
                getCities();
            });

            $('#lga').on('change', function() {
                getLcdas();
            });

            function getCities() {
                let state = $(this).val();
                if(state != '') {
                    $.ajax({
                        url: $('#city_url').val() + '/' + state,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#lga').empty(); 
                            $('#lga').append('<option value="">- - - Select LGA - - -</option>'); 

                            $.each(data, function(index, item) {
                                $('#lga').append($('<option>', {
                                    value: item.id,
                                    text: item.name
                                }));
                            });
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.error('Error fetching data: ' + textStatus, errorThrown);
                            $('#lga').empty().append('<option value="">Error loading data</option>');
                        }
                    });
                } else {
                    $('#lga').html('<option value="">- - - Select LGA - - -</option>');
                }
            }

            function getLcdas() {
                let lga = $(this).val();
                if(lga != '') {
                    $.ajax({
                        url: $('#lcda_url').val() + '/' + lga,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#lcda').empty(); 
                            $('#lcda').append('<option value="">- - - Select LCDA - - -</option>'); 

                            $.each(data, function(index, item) {
                                $('#lcda').append($('<option>', {
                                    value: item.id,
                                    text: item.name
                                }));
                            });
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.error('Error fetching data: ' + textStatus, errorThrown);
                            $('#lcda').empty().append('<option value="">Error loading data</option>');
                        }
                    });
                } else {
                    $('#lga').html('<option value="">- - - Select LCDA - - -</option>');
                }
            }
        });
    </script>
@endpush