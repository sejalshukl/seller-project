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
        $types = [
            'उद्यान',
            'समाज मंदिर',
            'मोकळी जागा',
            'जिमखाना',
            'जिम',
            'अभ्यासिका',
            'वाचनालय',
            'शॉपिंग सेंटर',
            'भाजी मार्केट',
            'हॉल',
            'दवाखाना',
            'वाहन तळ',
            'टाऊन सेंटर',
            'शौचालय',
            'मैदाने',
            'शाळा',
            'इतर',
            'नगर भवन',
            'महिला कल्याण केंद्र',
            'डिस्पेंसरी',
            'शॉपिंग सेंटर व भाजी मार्किट',
            'कल्चरल सेंटर'
        ]; // Add more if needed

        $counts = [];

        foreach ($types as $type) {
            $total = DB::table('kbmc_property_surveys')
                ->where('malmata_types', $type)
                ->where('is_draft', 0)
                ->count();

            $rented = DB::table('kbmc_property_surveys')
                ->where('malmata_types', $type)
                ->where('is_draft', 0)
                ->whereRaw("TRIM(is_it_rented) = 'हो'")
                ->count();

            $counts[$type] = [
                'total' => $total,
                'rented' => $rented,
            ];
        }

        return view('admin.dashboard', compact('counts'));
    }


    public function changeThemeMode()
    {
        $mode = request()->cookie('theme-mode');

        if ($mode == 'dark')
            Cookie::queue('theme-mode', 'light', 43800);
        else
            Cookie::queue('theme-mode', 'dark', 43800);

        return true;
    }
}
