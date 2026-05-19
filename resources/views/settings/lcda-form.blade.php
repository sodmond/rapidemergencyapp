@extends('layouts.app', ['title' => $isEdit ? 'Edit LCDA' : 'Add LCDA', 'activePage' => 'settings'])

@section('content')
<div class="row py-4">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-custom shadow-custom border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">{{ $isEdit ? 'Edit LCDA' : 'Add LCDA' }}</h6>
                </div>
                <div class="card-body px-0 pb-2">
                    @if (count($errors))
                        <div class="alert alert-danger mx-3">
                            <strong>Whoops!</strong> There are some problems with your input.<br>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="row px-3">
                        <div class="col">
                            <a href="{{ route('settings.lcdas') }}" class="btn bg-gradient-dark mb-0">
                                <i class="material-icons">arrow_back</i> LCDAs
                            </a>
                        </div>
                    </div>
                    <form class="row px-3" action="{{ $isEdit ? route('settings.lcdas.update', $lcda->id) : route('settings.lcdas.store') }}" method="post">
                        @csrf
                        <div class="col-md-4 my-2">
                            <div class="input-remit">
                                <label class="form-label">State</label>
                                <select class="form-control" id="state_id" required>
                                    <option value="">- - - Select State - - -</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}" @selected(old('state_id', optional($lcda->city)->state_id) == $state->id)>{{ $state->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 my-2">
                            <div class="input-remit">
                                <label class="form-label">City</label>
                                <select class="form-control" name="city_id" id="city_id" required>
                                    <option value="">- - - Select City - - -</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->id }}" data-state-id="{{ $city->state_id }}" @selected(old('city_id', $lcda->city_id) == $city->id)>{{ $city->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 my-2">
                            <div class="input-remit">
                                <label class="form-label">Status</label>
                                <select class="form-control" name="status" required>
                                    <option value="1" @selected((string) old('status', $lcda->status ?? 1) == '1')>Active</option>
                                    <option value="0" @selected((string) old('status', $lcda->status ?? 1) == '0')>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12 my-2">
                            <div class="input-remit">
                                <label class="form-label">LCDA Name</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $lcda->name) }}" required>
                            </div>
                        </div>
                        <div class="col-md-12 my-2">
                            <div class="input-remit">
                                <button type="submit" class="btn bg-gradient-custom w-100">{{ $isEdit ? 'Update LCDA' : 'Save LCDA' }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
    <script>
        function filterCitiesByState() {
            let selectedStateId = $('#state_id').val();

            $('#city_id option').each(function() {
                let optionStateId = $(this).data('state-id');

                if (!$(this).val()) {
                    $(this).show();
                    return;
                }

                if (selectedStateId && optionStateId == selectedStateId) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });

            if ($('#city_id option:selected').is(':hidden')) {
                $('#city_id').val('');
            }
        }

        $(document).ready(function() {
            filterCitiesByState();
            $('#state_id').on('change', function() {
                $('#city_id').val('');
                filterCitiesByState();
            });
        });
    </script>
@endpush
