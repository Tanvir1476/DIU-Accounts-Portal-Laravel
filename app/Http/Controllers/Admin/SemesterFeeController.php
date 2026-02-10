<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SemesterFee;

class SemesterFeeController extends Controller
{
    public function create()
    {
        $fees = SemesterFee::latest()->get();
        return view('admin.semester_fee.create', compact('fees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'department' => 'required',
            'semester' => 'required',
            'fee_type' => 'required',
            'amount' => 'required|numeric'
        ]);

        SemesterFee::create($request->all());

        return back()->with('success', 'Fee Added Successfully');
    }

    public function edit($id)
    {
        $fee = SemesterFee::findOrFail($id);
        $fees = SemesterFee::latest()->get();

        return view('admin.semester_fee.create', compact('fee', 'fees'));
    }

    public function update(Request $request, $id)
    {
        $fee = SemesterFee::findOrFail($id);

        $fee->update($request->all());

        return redirect()->route('admin.semester-fee.create')
            ->with('success', 'Updated Successfully');
    }

    public function destroy($id)
    {
        SemesterFee::findOrFail($id)->delete();

        return back()->with('success', 'Deleted Successfully');
    }
}
