<?php

namespace App\Http\Controllers;

use App\Models\BorrowLog;
use Illuminate\Http\Request;

class BorrowLogController extends Controller
{
    // Display a listing of the records
    public function index()
    {
        $logs = BorrowLog::latest()->get();
        return view('borrow_logs.index', compact('logs'));
    }

    // Show the form for creating a new record
    public function create()
    {
        return view('borrow_logs.create');
    }

    // Store a newly created record in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrower_name' => 'required|string|max:255',
            'book_title'    => 'required|string|max:255',
            'status'        => 'required|in:borrowed,returned',
        ]);

        BorrowLog::create($validated);

        return redirect()->route('borrow-logs.index')->with('success', 'Borrow record created successfully.');
    }

    // Show the form for editing the specified record
    public function edit(BorrowLog $borrowLog)
    {
        return view('borrow_logs.edit', compact('borrowLog'));
    }

    // Update the specified record in storage
    public function update(Request $request, BorrowLog $borrowLog)
    {
        $validated = $request->validate([
            'borrower_name' => 'required|string|max:255',
            'book_title'    => 'required|string|max:255',
            'status'        => 'required|in:borrowed,returned',
        ]);

        $borrowLog->update($validated);

        return redirect()->route('borrow-logs.index')->with('success', 'Borrow record updated successfully.');
    }

    // Remove the specified record from storage
    public function destroy(BorrowLog $borrowLog)
    {
        $borrowLog->delete();

        return redirect()->route('borrow-logs.index')->with('success', 'Borrow record deleted successfully.');
    }
}