<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    // public function index()
    // {
    //     return view('admin.dashboard');
    // }

    public function index()
    {
    $counts = [];

    // Define sub_malmata mapping
    $mapping = [
        'उद्यान' => ['उद्यान', 'उद्यान आणि बांधकाम'],
        'शौचालय' => ['सार्वजनिक शौचालय', 'सामुदायिक शौचालय', 'E-शौचालय'],
        'शाळा' => ['मैदान आहे', 'मैदान नाही']
    ];
    // dd($mapping);

    foreach ($mapping as $type => $subTypes) {
        $counts[$type] = DB::table('kbmc_property_surveys')
            ->where('malmata_types', $type)
            ->whereIn('sub_malmata', $subTypes)
            ->where('is_it_rented', 'हो')
            ->count();
            // dd($counts[$type]);
    }

    return view('admin.dashboard', compact('counts'));
   }

    public function changeThemeMode()
    {
        $mode = request()->cookie('theme-mode');

        if($mode == 'dark')
            Cookie::queue('theme-mode', 'light', 43800);
        else
            Cookie::queue('theme-mode', 'dark', 43800);

        return true;
    }

}
