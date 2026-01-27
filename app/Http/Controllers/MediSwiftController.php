<?php

namespace App\Http\Controllers;

use App\DataTables\MediSwiftDataTable;
use App\Http\Requests\MediSwiftRequest;
use App\Models\MediSwift;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

class MediSwiftController extends Controller
{
    public function __construct()
    {
        $this->middleware(['check.mediswift']);
    }

    public function index(MediSwiftDataTable $dataTable)
    {
        return $dataTable->render('mediswift.index');
    }

    public function new()
    {
        $states = State::where('status', 1)->get();
        return view('mediswift.new', compact('states'));
    }

    public function addNew(MediSwiftRequest $request)
    {
        $mediswift = new MediSwift();
        $mediswift->hospital_name = $request->hospital_name;
        $mediswift->emergency_phone = $request->emergency_phone;
        $mediswift->hospital_email = $request->hospital_email;
        $mediswift->team_name = $request->team_name;
        $mediswift->team_phone = $request->team_phone;
        $mediswift->state_id = $request->state;
        $mediswift->city_id = $request->lga;
        $mediswift->lcda_id = $request->lcda;
        $mediswift->address = $request->address;
        
        File::ensureDirectoryExists(storage_path('/app/public/agreement'));
        if(!empty($request->agreement)) {
            $filename = Str::random().'.'.$request->file('agreement')->extension();
            $request->file('agreement')->storeAs("agreement", $filename, 'public');
            $mediswift->agreement = $filename;
        }
        if ($mediswift->save()) {
            return back()->with('success', 'New MediSwift vendor added.');
        }
        return back()->withErrors(['err_msg' => 'Problem encountered, pls try again.']);
    }

    public function edit($id)
    {
        $mediswift = MediSwift::find($id);
        $states = State::where('status', 1)->get();
        return view('mediswift.view', compact('mediswift', 'states'));
    }

    public function update($id, MediSwiftRequest $request)
    {
        $mediswift = MediSwift::find($id);
        $mediswift->hospital_name = $request->hospital_name;
        $mediswift->emergency_phone = $request->emergency_phone;
        $mediswift->hospital_email = $request->hospital_email;
        $mediswift->team_name = $request->team_name;
        $mediswift->team_phone = $request->team_phone;
        $mediswift->state_id = $request->state;
        $mediswift->city_id = $request->lga;
        $mediswift->lcda_id = $request->lcda;
        $mediswift->address = $request->address;
        
        if(!empty($request->agreement)) {
            if (Storage::exists('public/agreement/'.$mediswift->agreement)) {
                Storage::delete('public/agreement/'.$mediswift->agreement);
            }
            $filename = Str::random().'.'.$request->file('agreement')->extension();
            $request->file('agreement')->storeAs("agreement", $filename, 'public');
            $mediswift->agreement = $filename;
        }
        if ($mediswift->save()) {
            return back()->with('success', 'MediSwift vendor has been updated.');
        }
        return back()->withErrors(['err_msg' => 'Problem encountered, pls try again.']);
    }

    public function delete($id)
    {
        $mediswift = MediSwift::find($id);
        if($mediswift) {
            if (Storage::exists('public/agreement/'.$mediswift->agreement)) {
                Storage::delete('public/agreement/'.$mediswift->agreement);
            }
            $mediswift->delete();
            return redirect()->route('mediswift')->withErrors(['err_msg' => 'MediSwift record has been deleted.']);
        }
    }
}
