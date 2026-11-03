<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FinanceController extends Controller
{
    // Shared sample fees (used by the list and the edit page).
    // Replace with Eloquent queries later.
    private function feesData(): array
    {
        $fees = [
            ['id' => 1, 'name' => 'Terminal Maintenance Fee', 'type' => 'Service Fee', 'amount' => 50, 'effective' => '2025-06-01', 'status' => 'Active',   'notes' => 'Regular maintenance fee for terminal facilities.'],
            ['id' => 2, 'name' => 'Ticketing Fee',            'type' => 'Service Fee', 'amount' => 25, 'effective' => '2025-06-01', 'status' => 'Active',   'notes' => ''],
            ['id' => 3, 'name' => 'Convenience Fee',          'type' => 'Service Fee', 'amount' => 20, 'effective' => '2025-06-01', 'status' => 'Pending',  'notes' => ''],
            ['id' => 4, 'name' => 'Environmental Fee',        'type' => 'Other',       'amount' => 10, 'effective' => '2025-06-01', 'status' => 'Active',   'notes' => ''],
            ['id' => 5, 'name' => 'Late Payment Fee',         'type' => 'Penalty',     'amount' => 50, 'effective' => '2025-06-01', 'status' => 'Inactive', 'notes' => ''],
        ];

        // Fees saved from the Add Terminal Fee form (kept in the session for now)
        $nextId = count($fees) + 1;
        foreach (session('new_fees', []) as $n) {
            $fees[] = [
                'id'        => $nextId++,
                'name'      => $n['fee_name'],
                'type'      => $n['fee_type'],
                'amount'    => $n['amount'],
                'effective' => $n['effective_date'],
                'status'    => 'Active',
                'notes'     => $n['description'] ?? '',
            ];
        }

        return $fees;
    }

    private function feeOptions(): array
    {
        return [
            'feeTypes' => ['Service Fee', 'Penalty', 'Other', 'Terminal Usage', 'Parking', 'Loading / Unloading', 'Baggage Handling'],
            'statuses' => ['Active', 'Inactive', 'Pending'],
        ];
    }

    private function feeFind($id): ?array
    {
        foreach ($this->feesData() as $f) {
            if ((int) $f['id'] === (int) $id) {
                return $f;
            }
        }

        return null;
    }

    public function index()
    {
        $fees  = $this->feesData();
        $types = array_values(array_unique(array_column($fees, 'type')));

        return view('pages.finance.index', compact('fees', 'types'));
    }

    // Display Add Terminal Fee Form
    public function createFee()
    {
        return view('pages.finance.create-fee', [
            'feeTypes' => ['Terminal Usage', 'Parking', 'Loading / Unloading', 'Baggage Handling', 'Other'],
        ]);
    }

    // Save Terminal Fee
    public function storeFee(Request $request)
    {
        $validated = $request->validate([
            'fee_name'       => 'required|string|max:255',
            'fee_type'       => 'required|string|max:100',
            'amount'         => 'required|numeric|min:0',
            'effective_date' => 'required|date',
            'description'    => 'nullable|string|max:500',
        ]);

        $newFees = session('new_fees', []);

        $newFees[] = [
            'id'             => 'TF-' . str_pad(count($newFees) + 1, 3, '0', STR_PAD_LEFT),
            'fee_name'       => $validated['fee_name'],
            'fee_type'       => $validated['fee_type'],
            'amount'         => $validated['amount'],
            'effective_date' => $validated['effective_date'],
            'description'    => $validated['description'] ?? null,
        ];

        session(['new_fees' => $newFees]);

        return redirect()
            ->route('finance.index')
            ->with('success', 'Terminal fee saved successfully!');
    }

    // Display Edit Finance Fee page
    public function editFee($id)
    {
        $fee = $this->feeFind($id);
        abort_if(! $fee, 404);

        return view('pages.finance.edit-fee', ['fee' => $fee] + $this->feeOptions());
    }

    // Save the changes
    public function updateFee(Request $request, $id)
    {
        abort_if(! $this->feeFind($id), 404);

        $o = $this->feeOptions();

        $data = $request->validate([
            'fee_name'       => 'required|string|max:255',
            'fee_type'       => 'required|in:' . implode(',', $o['feeTypes']),
            'amount'         => 'required|numeric|min:0',
            'effective_date' => 'required|date',
            'status'         => 'required|in:' . implode(',', $o['statuses']),
            'notes'          => 'nullable|string|max:500',
        ]);

        // TODO: save to your database, e.g. Fee::findOrFail($id)->update($data);

        return redirect()->route('finance.index')->with('success', 'Fee updated successfully.');
    }
}