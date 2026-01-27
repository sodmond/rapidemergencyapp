<?php

namespace App\Http\Controllers;

use App\DataTables\TowSwiftDataTable;
use App\Http\Requests\TowSwiftRequest;
use App\Models\State;
use App\Models\TowSwift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

class TowSwiftController extends Controller
{
    public function __construct()
    {
        $this->middleware(['check.towswift']);
    }

    public function index(TowSwiftDataTable $dataTable)
    {
        return $dataTable->render('towswift.index');
    }

    public function new()
    {
        $states = State::where('status', 1)->get();
        return view('towswift.new', compact('states'));
    }

    public function addNew(TowSwiftRequest $request)
    {
        $towswift = new TowSwift();
        $towswift->name = $request->name;
        $towswift->email = $request->email;
        $towswift->phone = $request->phone;
        $towswift->phone_alt = $request->phone_alt;
        $towswift->state_id = $request->state;
        $towswift->lga = $request->lga;
        $towswift->lcda_id = $request->lcda;
        $towswift->vehicle_plate_no = $request->vehicle_plate_no;
        
        if(!empty($request->file('vehicle_image'))) {
            $vehicle_images = [];
            File::ensureDirectoryExists(storage_path('/app/public/vehicle_images'));
            foreach ($request->file('vehicle_image') as $image) {
                $imgName = Str::random().'.'.$image->extension();
                $newSize = 800;
                $thumbnail = ImageManager::gd()->read($image->path());
                if ($thumbnail->width() < $newSize || $thumbnail->height() < $newSize) {
                    $thumbnail->save(storage_path('/app/public/vehicle_images/'. $imgName));
                } else {
                    $thumbnail->scaleDown($newSize)->save(storage_path('/app/public/vehicle_images/'. $imgName));
                }
                $vehicle_images[] = $imgName;
            }
            $towswift->vehicle_image = implode(',', $vehicle_images);
        }
        if ($towswift->save()) {
            return back()->with('success', 'New TowSwift vendor added.');
        }
        return back()->withErrors(['err_msg' => 'Problem encountered, pls try again.']);
    }

    public function edit($id)
    {
        $towswift = TowSwift::find($id);
        $states = State::where('status', 1)->get();
        return view('towswift.view', compact('towswift', 'states'));
    }

    public function update($id, TowSwiftRequest $request)
    {
        $towswift = TowSwift::find($id);
        $towswift->name = $request->name;
        $towswift->email = $request->email;
        $towswift->phone = $request->phone;
        $towswift->phone_alt = $request->phone_alt;
        $towswift->state_id = $request->state;
        $towswift->lga = $request->lga;
        $towswift->lcda_id = $request->lcda;
        $towswift->vehicle_plate_no = $request->vehicle_plate_no;
        
        $vehicleImages = explode(',', $towswift->vehicle_image);
        $deletedVehicleImages = array_diff($vehicleImages, $request->old_vehicle_image);
        foreach($deletedVehicleImages as $image) {
            if (Storage::exists('public/vehicle_images/'.$image)) {
                Storage::delete('public/vehicle_images/'.$image);
            }
        }
        $newVehicleImages = array_intersect($vehicleImages, $request->old_vehicle_image);
        if(!empty($request->vehicle_image)) {
            foreach($request->file('vehicle_image') as $key => $image) {
                if(isset($vehicleImages[$key])) {
                    $findKey = array_search($vehicleImages[$key], $newVehicleImages);
                    unset($newVehicleImages[$findKey]);
                    if (Storage::exists('public/vehicle_images/'.$vehicleImages[$key])) {
                        Storage::delete('public/vehicle_images/'.$vehicleImages[$key]);
                        unset($newVehicleImages[$findKey]);
                    }
                }
                $imgName = Str::random().'.'.$image->extension();
                $newSize = 800;
                $thumbnail = ImageManager::gd()->read($image->path());
                if ($thumbnail->width() < $newSize || $thumbnail->height() < $newSize) {
                    $thumbnail->save(storage_path('/app/public/vehicle_images/'. $imgName));
                } else {
                    $thumbnail->scaleDown($newSize)->save(storage_path('/app/public/vehicle_images/'. $imgName));
                }
                $newVehicleImages[] = $imgName;
            }
        }
        $towswift->vehicle_image = implode(',', $newVehicleImages);
        if ($towswift->save()) {
            return back()->with('success', 'TowSwift vendor has been updated.');
        }
        return back()->withErrors(['err_msg' => 'Problem encountered, pls try again.']);
    }

    public function delete($id)
    {
        $towswift = TowSwift::find($id);
        if($towswift) {
            $vehicleImages = explode(',', $towswift->vehicle_image);
            foreach($vehicleImages as $image) {
                if (Storage::exists('public/vehicle_images/'.$image)) {
                    Storage::delete('public/vehicle_images/'.$image);
                }
            }
            $towswift->delete();
            return redirect()->route('towswift')->withErrors(['err_msg' => 'TowSwift record has been deleted.']);
        }
    }
}
