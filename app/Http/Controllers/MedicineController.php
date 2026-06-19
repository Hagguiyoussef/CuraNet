<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicine::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('stock')) {
            if ($request->stock === 'low')  $query->whereColumn('quantity', '<=', 'min_stock')->where('quantity', '>', 0);
            if ($request->stock === 'out')  $query->where('quantity', 0);
            if ($request->stock === 'ok')   $query->whereColumn('quantity', '>', 'min_stock');
        }

        $medicines = $query->orderBy('name')->paginate(12)->withQueryString();

        if ($request->ajax() || $request->has('ajax')) {
            return response()->json([
                'html'  => view('medicines._table', compact('medicines'))->render(),
                'total' => $medicines->total(),
            ]);
        }

        return view('medicines.index', compact('medicines'));
    }

    public function create()
    {
        return view('medicines.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255', Rule::unique('medicines', 'name')->where('clinic_id', auth()->user()->clinic_id)],
            'category'  => 'nullable|string|max:100',
            'quantity'  => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'price'     => 'required|numeric|min:0',
        ]);

        Medicine::create($request->all());

        return redirect()->route('medicines.index')->with('success', 'Medicine added.');
    }

    public function edit(Medicine $medicine)
    {
        return view('medicines.form', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255', Rule::unique('medicines', 'name')->where('clinic_id', auth()->user()->clinic_id)->ignore($medicine->id)],
            'category'  => 'nullable|string|max:100',
            'quantity'  => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'price'     => 'required|numeric|min:0',
        ]);

        $medicine->update($request->all());

        return redirect()->route('medicines.index')->with('success', 'Medicine updated.');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->route('medicines.index')->with('success', 'Medicine deleted.');
    }

    public function restock(Request $request, Medicine $medicine)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $medicine->increment('quantity', $request->quantity);
        return response()->json(['success' => true, 'quantity' => $medicine->fresh()->quantity]);
    }
}
