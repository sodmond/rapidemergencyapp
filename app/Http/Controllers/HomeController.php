<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Lcda;
use App\Models\MediSwift;
use App\Models\TowSwift;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = User::all();
        $towswift = TowSwift::all();
        $mediswift = MediSwift::all();
        return view('home', compact('user', 'towswift', 'mediswift'));
    }

    public function home()
    {
        return redirect('/home');
    }

    public function cities($state_id)
    {
        $cities = City::where('state_id', $state_id)->where('status', 1)->orderBy('name')->get()->toArray();
        return response()->json($cities, 200);
    }

    public function lcdas($city_id)
    {
        $cities = Lcda::where('city_id', $city_id)->where('status', 1)->orderBy('name')->get()->toArray();
        return response()->json($cities, 200);
    }
}
