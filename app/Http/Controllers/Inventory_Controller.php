<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\inventory;

class Inventory_Controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Inventory = inventory::latest()->get();
        return view('Inventory.index', compact('Inventory'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Inventory.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product' => 'required',
            'description' => 'required'
        ]);

        inventory::create($request->all());

        return redirect()->route('Inventory.index')
        ->with('success', 'Successfully Created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(inventory $Inventory)
    {
        return view('Inventory.show', compact('Inventory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(inventory $Inventory)
    {
        return view('Inventory.edit', compact('Inventory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, inventory $Inventory)
    {
        $request->validate([
            'product' => 'required',
            'description' => 'required'
        ]);

        $Inventory->update($request->all());

        return redirect()->route('Inventory.index')
        ->with('success', 'Successfully Updated.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(inventory $Inventory)
    {
        $Inventory->delete();
        return redirect()->route('Inventory.index')
        ->with('success', 'Successfully Deleted.');
    }
}
