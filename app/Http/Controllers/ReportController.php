<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index($type)
    {
        $reports = Report::where('type', $type)->latest()->get();
        return view('reports.index', compact('reports', 'type'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required',
            'report_date' => 'required|date',
            'file' => 'required|mimes:pdf,xlsx,docx|max:2048'
        ]);

        $path = $request->file('file')->store('reports');

        Report::create([
            'title' => $request->title,
            'type' => $request->type,
            'report_date' => $request->report_date,
            'file_path' => $path,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Laporan berhasil di-backup!');
    }
}