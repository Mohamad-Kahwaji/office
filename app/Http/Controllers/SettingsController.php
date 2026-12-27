<?php

namespace App\Http\Controllers;

use App\Models\Directorate;
use App\Models\Qualification;
use App\Models\Skills;
use App\Models\Specialization;

class SettingsController extends Controller
{
    public function index()
    {
        $directorates    = Directorate::latest()->get();
        $qualifications  = Qualification::latest()->get();
        $skills          = Skills::latest()->get();
        $specializations = Specialization::latest()->get();

        return view('Settings', compact(
            'directorates',
            'qualifications',
            'skills',
            'specializations'
        ));
    }
}
