@extends('layouts.app', ['title' => 'MediSwift', 'activePage' => 'mediswift'])

@section('content')
<div class="row py-4">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-custom shadow-custom border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">Manage MediSwift</h6>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="row">
                        <div class="col">
                            <h6 class="text-white text-capitalize ps-3">Manage MediSwift</h6>
                        </div>
                        <div class="col text-end">
                            <a class="btn bg-gradient-custom" href="{{ route('mediswift.new') }}">
                                <i class="material-icons">add</i> Add New</a>
                        </div>
                    </div>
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
                        <div class="col-md-12">
                            <div class="table-responsive">{{ $dataTable->table() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteVendorModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Delete MediSwift Record?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">x</span>
                </button>
            </div>
            <div class="modal-body">Are you sure you want to delete MedSwift vendor "<span id="vendorName"></span>"</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                <button id="modalConfirm" class="btn btn-danger" onclick="window.location.href='{{ route('logout') }}'">Proceed</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
    <script>
        function deleteVendor(id) {
            $('#vendorName').text($('tr[id='+id+']').children('td').first().text());
            $('#modalConfirm').attr('onclick', "window.location.href='{{ url('/mediswift')}}/" + id + "/delete'")
            $('#deleteVendorModal').modal('show');
        }
    </script>
@endpush