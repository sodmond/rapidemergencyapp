@extends('layouts.app', ['title' => 'Edit TowSwift', 'activePage' => 'towswift'])

@section('content')
<div class="row py-4">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-custom shadow-custom border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">Edit TowSwift Details</h6>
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
                                    <a class="btn bg-gradient-custom" href="{{ route('towswift') }}">
                                        <i class="material-icons">arrow_back</i> TowSwift List</a>
                                </div>
                            </div>
                            <form class="row" action="{{ route('towswift.update', ['id' => $towswift->id]) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-6 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="name" value="{{ $towswift->name ?? old('name') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" value="{{ $towswift->email ?? old('email') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Phone</label>
                                        <input type="number" class="form-control" name="phone" value="{{ $towswift->phone ?? old('phone') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Alternate Phone</label>
                                        <input type="number" class="form-control" name="phone_alt" value="{{ $towswift->phone_alt ?? old('phone_alt') }}">
                                    </div>
                                </div>
                                <div class="col-md-4 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">State of Service</label>
                                        <select class="form-control" name="state" value="{{ old('state') }}" id="state" required>
                                            <option value="">- - - Select State - - -</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->id }}" @selected($towswift->state_id == $state->id)>{{ $state->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">LGA</label>
                                        <select class="form-control" name="lga" value="{{ old('lga') }}" id="lga" required>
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
                                        <label class="form-label">Vehicle Plate Number</label>
                                        <input type="text" class="form-control" name="vehicle_plate_no" value="{{ $towswift->vehicle_plate_no ?? old('vehicle_plate_no') }}" required>
                                    </div>
                                </div>
                                <div class="col pt-3">
                                    <label class="text-dark" style="float:left;">Upload Vehicle Image</label>
                                    <button type="button" class="btn bg-gradient-primary btn-sm" style="float:right;" id="add_more_image_btn">
                                        Add More Image</button>
                                </div>
                                <div class="col-md-12 mb-4">
                                    <div id="product_image_section">
                                        <?php $vehicleImages = explode(',', $towswift->vehicle_image) ?>
                                        @foreach ($vehicleImages as $key => $image)
                                        <div class="row mt-4">
                                            <div class="col-2 text-center">
                                                <a href="{{ asset('storage/vehicle_images/'.$image) }}" target="_blank">
                                                    <img src="{{ asset('storage/vehicle_images/'.$image) }}" class="img-fluid" style="max-height: 50px;" alt="">
                                                </a>
                                            </div>
                                            <div class="col-7">
                                                <div class="input-remit">
                                                    <input type="file" class="form-control imageUpload" id="image" name="vehicle_image[]">
                                                    <input type="hidden" name="old_vehicle_image[]" value="{{ $image }}">
                                                </div>
                                            </div>
                                            <div class="col-2">
                                                @if($key != 0)
                                                <a class="btn btn-sm btn-link remove_field text-danger" href="#">Remove Image</a>
                                                @endif
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <small class="text-info">Allowed images; .jpg, .png, .jpeg | Max: 10MB | Min-Width: 300px (Square Dimension)</small>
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
                let state = $(this).val();
                if(state != '') {
                    get_cities(state);
                } else {
                    $('#lga').html('<option value="">- - - Select LGA - - -</option>');
                }
            });
            get_cities($('#state').val());
        });

        // Vehicle Images
        let max_fields = 5; 
        let wrapper = $('#product_image_section');
        let add_btn = $('#add_more_image_btn');
        let x = $('#product_image_section').children().length;
        $(add_btn).click(function(e){ //alert();
            e.preventDefault();
            if(x < max_fields){
                x++;
                $(wrapper).append($('#image_add').html());
            }
        });
        $(wrapper).on("click",".remove_field", function(e){
            e.preventDefault(); 
            let parentDiv = $(this).parent('div')
            $(parentDiv).parent('div').remove(); x--;
            //console.log(x);
        });
        $('div').on('change', '.imageUpload', function(){ //alert();
            let imageContainer = $(this).parent('div');
            let imageCol = $(imageContainer).parent('div');
            let imageRow = $(imageCol).parent('div');
            $(imageRow).children(':first-child').html("<img src='"+URL.createObjectURL(event.target.files[0])+"' class='img-fluid' style='max-height: 50px;'>");
        });
        // Vehicle Images End

        // State->LGA function
        function get_cities(stateId) {
            $.ajax({
                url: $('#city_url').val() + '/' + stateId,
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
                },
                complete: function() {
                    //alert('completed');
                    let savedStateId = {{ $towswift->state_id }};
                    if(stateId == savedStateId) {
                        $('#lga').val('{{$towswift->lga}}').trigger('change');
                    }
                    get_lcdas($('#lga').val());
                }
            });
        }

        // LGA->LCDA function
        function get_lcdas(cityId) {
            $.ajax({
                url: $('#lcda_url').val() + '/' + cityId,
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
                    $('#lga').empty().append('<option value="">Error loading data</option>');
                },
                complete: function() {
                    //alert('completed');
                    let savedCityId = {{ $towswift->lga }};
                    if(cityId == savedCityId) {
                        $('#lcda').val('{{$towswift->lcda_id}}').trigger('change');
                    }
                }
            });
        }
    </script>
@endpush