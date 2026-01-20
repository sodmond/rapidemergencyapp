@extends('layouts.app', ['title' => 'Dashboard', 'activePage' => 'home'])

@section('content')
<div class="row my-4 pb-4">
    <div class="col-md-6">
        @if(in_array(auth('web')->user()->user_role_id, [1,2]))
        <a class="btn bg-gradient-custom" href="{{ route('towswift.new') }}">
            <i class="fas fa-truck-pickup"></i> Add TowSwift
        </a>
        @endif
        @if(in_array(auth('web')->user()->user_role_id, [1,3]))
        <a class="btn bg-gradient-success" href="{{ route('mediswift.new') }}">
            <i class="material-icons">medical_services</i> Add MediSwift
        </a>
        @endif
    </div>
</div>
@if(auth('web')->user()->user_role_id == 1)
<div class="row my-4 pb-4">
    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-dark shadow-dark text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-symbols-outlined opacity-10">person_shield</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">All Admin</p>
                    <h4 class="mb-0">{{ number_format($user->count()) }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0">overall number of admin</p>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-danger shadow-danger text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-symbols-outlined opacity-10">auto_towing</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Total TowSwift</p>
                    <h4 class="mb-0">{{ number_format($towswift->count()) }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0">total number of towswift</p>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-symbols-outlined opacity-10">medical_services</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Total MediSwift</p>
                    <h4 class="mb-0">{{ number_format($mediswift->count()) }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0">total number of mediswift</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection