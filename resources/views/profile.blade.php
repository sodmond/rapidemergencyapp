@extends('layouts.app', ['title' => 'My Profile', 'activePage' => 'profile'])

@section('content')
<div class="page-header min-height-300 border-radius-xl mt-4" style="background-image: url('{{ asset('img/rapid.webp') }}');">
    <span class="mask  bg-gradient-custom  opacity-6"></span>
</div>

<div class="card card-body mx-3 mx-md-4 mt-n6">
    <div class="row gx-4 mb-2">
        <div class="col-auto">
            <div class="avatar avatar-xl position-relative">
                <img src="{{ asset('img/placeholder-profile-pic.jpg') }}" alt="profile_image" class="w-100 border-radius-lg shadow-sm">
            </div>
        </div>
        <div class="col-auto my-auto">
            <div class="h-100">
                <h5 class="mb-1">{{ auth()->user()->firstname .' '. auth()->user()->lastname }}</h5>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 my-sm-auto ms-sm-auto me-sm-0 mx-auto mt-3">
            <a class="btn btn-sm btn-dark" href="#editProfile">
                <i class="material-icons text-lg position-relative">person</i>
                <span class="ms-1">Edit Profile</span>
            </a>
            <a class="btn btn-sm btn-dark" href="#passwordSection">
                <i class="material-icons text-lg position-relative">lock</i>
                <span class="ms-1">Change Password</span>
            </a>
        </div>
    </div>                       
</div>

<div class="row py-4" id="editProfile">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-custom shadow-custom border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">Profile Details</h6>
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
                            <form class="row" action="{{ route('profile.update') }}" method="post">
                                @csrf
                                @method('put')
                                <div class="col-md-12 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="lastname" value="{{ auth()->user()->name }}" required>
                                    </div>
                                </div>
                                <div class="col-md-12 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" value="{{ auth()->user()->email }}" required>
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

<div class="row py-4" id="passwordSection">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-custom shadow-custom border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">Change Password</h6>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="row">
                        <fieldset class="col">
                            <form class="row" action="{{ route('profile.password') }}" method="post">
                                @csrf
                                @method('put')
                                <div class="col-md-12 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Current Password</label>
                                        <input type="password" class="form-control" name="old_password" required>
                                    </div>
                                </div>
                                <div class="col-md-12 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">New Password</label>
                                        <input type="password" class="form-control" name="password" required>
                                    </div>
                                </div>
                                <div class="col-md-12 my-2">
                                    <div class="input-remit">
                                        <label class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control" name="password_confirmation" required>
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
@endsection