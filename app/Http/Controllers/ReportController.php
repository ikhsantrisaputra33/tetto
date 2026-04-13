<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Employee;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with('employee');

        if ($request->search) {
            $query->where('tool_name','like','%'.$request->search.'%')
                  ->orWhereHas('employee', function($q) use ($request){
                      $q->where('name','like','%'.$request->search.'%');
                  });
        }

        if ($request->status) {
            $query->where('status',$request->status);
        }

        $reports = $query->paginate(5);
        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('reports.create', compact('employees'));
    }

    public function store(Request $request)
    {
        Report::create($request->all());
        return redirect('/')->with('success','Data berhasil ditambah');
    }

    public function edit($id)
    {
        $report = Report::findOrFail($id);
        $employees = Employee::all();
        return view('reports.edit', compact('report','employees'));
    }

    public function update(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $report->update($request->all());
        return redirect('/')->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Report::destroy($id);
        return redirect('/')->with('success','Data berhasil dihapus');
    }
}