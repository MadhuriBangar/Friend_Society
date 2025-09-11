<?php

namespace App\Http\Controllers\Admin\LoanManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoanPurpose;

class LoanPurposeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $purposes = LoanPurpose::latest()->get();
        return view('admin.loan.loan_purpose.index', compact('purposes'));
    }

    public function create()
    {
        return view('admin.loan.loan_purpose.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:loan_purposes,name',
        ]);

        LoanPurpose::create([
            'name' => $request->name,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('loan-purposes.index')
            ->with('success', 'Loan purpose added successfully.');
    }

    public function edit(LoanPurpose $loanPurpose)
    {
        return view('admin.loan.loan_purpose.edit', compact('loanPurpose'));
    }

    public function update(Request $request, LoanPurpose $loanPurpose)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:loan_purposes,name,' . $loanPurpose->id,
        ]);

        $loanPurpose->update([
            'name' => $request->name,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('loan-purposes.index')
            ->with('success', 'Loan purpose updated successfully.');
    }

    public function destroy(LoanPurpose $loanPurpose)
    {
        $loanPurpose->delete();
        return redirect()->route('loan-purposes.index')
            ->with('success', 'Loan purpose deleted successfully.');
    }
}
