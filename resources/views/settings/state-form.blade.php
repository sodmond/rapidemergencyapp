@extends('layouts.app', ['title' => $isEdit ? 'Edit State' : 'Add State', 'activePage' => 'settings'])

@section('content')
<div class="row py-4">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-custom shadow-custom border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">{{ $isEdit ? 'Edit State' : 'Add State' }}</h6>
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
                            <a href="{{ route('settings.states') }}" class="btn bg-gradient-dark mb-0">
                                <i class="material-icons">arrow_back</i> States
                            </a>
                        </div>
                    </div>
                    <form class="row px-3" action="{{ $isEdit ? route('settings.states.update', $state->id) : route('settings.states.store') }}" method="post">
                        @csrf
                        <div class="col-md-8 my-2">
                            <div class="input-remit">
                                <label class="form-label">State Name</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $state->name) }}" required>
                            </div>
                        </div>
                        <div class="col-md-4 my-2">
                            <div class="input-remit">
                                <label class="form-label">Status</label>
                                <select class="form-control" name="status" required>
                                    <option value="1" @selected((string) old('status', $state->status ?? 1) == '1')>Active</option>
                                    <option value="0" @selected((string) old('status', $state->status ?? 1) == '0')>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12 my-2">
                            <div class="input-remit">
                                <button type="submit" class="btn bg-gradient-custom w-100">{{ $isEdit ? 'Update State' : 'Save State' }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
