@extends('layouts.app', ['title' => 'States', 'activePage' => 'settings'])

@section('content')
<div class="row py-4">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-custom shadow-custom border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">Manage States</h6>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="row px-3 mb-3">
                        <div class="col">
                            <a href="{{ route('settings') }}" class="btn bg-gradient-dark mb-0">
                                <i class="material-icons">arrow_back</i> Settings
                            </a>
                        </div>
                        <div class="col text-end">
                            <a href="{{ route('settings.states.new') }}" class="btn bg-gradient-custom mb-0">
                                <i class="material-icons">add</i> Add State
                            </a>
                        </div>
                    </div>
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
                    @if (session('success'))
                        <div class="alert alert-success mx-3"><strong>Success!</strong> {{ session('success') }}</div>
                    @endif
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">{{ $dataTable->table() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteRecordModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete State Record?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">x</span>
                </button>
            </div>
            <div class="modal-body">Are you sure you want to delete state "<span id="recordName"></span>"</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                <button id="modalConfirm" class="btn btn-danger">Proceed</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
    <script>
        const deleteStateModalElement = document.getElementById('deleteRecordModal');
        const deleteStateModal = new bootstrap.Modal(deleteStateModalElement);
        const deleteStateConfirmButton = document.getElementById('modalConfirm');

        function deleteRecord(id, name) {
            $('#recordName').text(name);
            deleteStateConfirmButton.onclick = function() {
                window.location.href = '{{ url('settings/states') }}/' + id + '/delete';
            };
            deleteStateModal.show();
        }
    </script>
@endpush
