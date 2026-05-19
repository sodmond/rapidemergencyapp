<?php

namespace App\Http\Controllers;

use App\DataTables\CityDataTable;
use App\DataTables\LcdaDataTable;
use App\DataTables\StateDataTable;
use App\Http\Requests\CityRequest;
use App\Http\Requests\LcdaRequest;
use App\Http\Requests\StateRequest;
use App\Models\City;
use App\Models\Lcda;
use App\Models\State;
use App\Exports\UsersExport;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class SettingsController extends Controller
{
    public function index()
    {
        $adminRoles = DB::table('user_roles')->get();
        $admins = User::all(); //dd($admins, $admins[0]->user_role);
        return view('settings', compact('adminRoles', 'admins'));
    }

    public function states(StateDataTable $dataTable)
    {
        return $dataTable->render('settings.states');
    }

    public function cities(CityDataTable $dataTable)
    {
        return $dataTable->render('settings.cities');
    }

    public function lcdas(LcdaDataTable $dataTable)
    {
        return $dataTable->render('settings.lcdas');
    }

    public function newState()
    {
        return view('settings.state-form', [
            'state' => new State(),
            'isEdit' => false,
        ]);
    }

    public function storeState(StateRequest $request)
    {
        State::create($request->validated());

        return redirect()->route('settings.states')->with('success', 'State has been added.');
    }

    public function editState($id)
    {
        $state = State::findOrFail($id);

        return view('settings.state-form', [
            'state' => $state,
            'isEdit' => true,
        ]);
    }

    public function updateState($id, StateRequest $request)
    {
        $state = State::findOrFail($id);
        $state->update($request->validated());

        return redirect()->route('settings.states')->with('success', 'State has been updated.');
    }

    public function deleteState($id)
    {
        try {
            $state = State::findOrFail($id);
            $state->delete();
        } catch (QueryException $e) {
            return redirect()->route('settings.states')->withErrors(['err_msg' => 'State could not be deleted because it is linked to other records.']);
        }

        return redirect()->route('settings.states')->with('success', 'State has been deleted.');
    }

    public function newCity()
    {
        return view('settings.city-form', [
            'city' => new City(),
            'states' => State::orderBy('name')->get(),
            'isEdit' => false,
        ]);
    }

    public function storeCity(CityRequest $request)
    {
        City::create($request->validated());

        return redirect()->route('settings.cities')->with('success', 'City has been added.');
    }

    public function editCity($id)
    {
        $city = City::findOrFail($id);

        return view('settings.city-form', [
            'city' => $city,
            'states' => State::orderBy('name')->get(),
            'isEdit' => true,
        ]);
    }

    public function updateCity($id, CityRequest $request)
    {
        $city = City::findOrFail($id);
        $city->update($request->validated());

        return redirect()->route('settings.cities')->with('success', 'City has been updated.');
    }

    public function deleteCity($id)
    {
        try {
            $city = City::findOrFail($id);
            $city->delete();
        } catch (QueryException $e) {
            return redirect()->route('settings.cities')->withErrors(['err_msg' => 'City could not be deleted because it is linked to other records.']);
        }

        return redirect()->route('settings.cities')->with('success', 'City has been deleted.');
    }

    public function newLcda()
    {
        return view('settings.lcda-form', [
            'lcda' => new Lcda(),
            'states' => State::orderBy('name')->get(),
            'cities' => City::with('state')->orderBy('name')->get(),
            'isEdit' => false,
        ]);
    }

    public function storeLcda(LcdaRequest $request)
    {
        Lcda::create($request->validated());

        return redirect()->route('settings.lcdas')->with('success', 'LCDA has been added.');
    }

    public function editLcda($id)
    {
        $lcda = Lcda::findOrFail($id);

        return view('settings.lcda-form', [
            'lcda' => $lcda,
            'states' => State::orderBy('name')->get(),
            'cities' => City::with('state')->orderBy('name')->get(),
            'isEdit' => true,
        ]);
    }

    public function updateLcda($id, LcdaRequest $request)
    {
        $lcda = Lcda::findOrFail($id);
        $lcda->update($request->validated());

        return redirect()->route('settings.lcdas')->with('success', 'LCDA has been updated.');
    }

    public function deleteLcda($id)
    {
        try {
            $lcda = Lcda::findOrFail($id);
            $lcda->delete();
        } catch (QueryException $e) {
            return redirect()->route('settings.lcdas')->withErrors(['err_msg' => 'LCDA could not be deleted because it is linked to other records.']);
        }

        return redirect()->route('settings.lcdas')->with('success', 'LCDA has been deleted.');
    }

    public function newAdmin(Request $request)
    {
        $this->validate($request, [
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email:rfc,dns', 'unique:users'],
            'role' => ['required', 'integer'],
            'password' => ['required', 'min:6', 'confirmed'],
            'password_confirmation' => ['required', 'min:6'],
        ]);
        $admin = new User();
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->user_role_id = $request->role;
        $admin->password = Hash::make($request->password);
        $admin->save();
        return back()->with('success', 'New administrator has been added.');
    }

    public function deleteAdmin($id)
    {
        if ($id == 1 || $id == auth('web')->id()) {
            return back()->withErrors(['adm_err' => 'Administrator cannot be deleted']);
        }
        $admin = User::find($id);
        $admin->delete();
        return back()->with('success', 'Administrator has been deleted');
    }
}
