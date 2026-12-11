<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\Employee;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    function index()
    {
        $pageTitle = 'Home';

        // DATA KARYAWAN PER POSISI
        $positions = Position::withCount('employees')->get();

        // DATA KELOMPOK UMUR
        $ageLabels = [
            '20-29 Tahun',
            '30-39 Tahun',
            '40-50 Tahun',
        ];

        $ageCounts = [
            Employee::whereBetween('age', [20, 29])->count(),
            Employee::whereBetween('age', [30, 39])->count(),
            Employee::whereBetween('age', [40, 50])->count(),
        ];

        return view('home', [
            'pageTitle' => $pageTitle,
            'labels' => $positions->pluck('name'),
            'counts' => $positions->pluck('employees_count'),
            'ageLabels' => $ageLabels,
            'ageCounts' => $ageCounts,
        ]);
    }
}
