<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GadgetController extends Controller
{
    // Display the form
    public function create()
    {
        return view('wishlist');
    }

    // Handle form submission and validation
    public function store(Request $request)
    {
        // Validate the form inputs
        $request->validate([
            'gadget_name' => 'required|min:3',
            'brand' => 'required|min:2',
            'price' => 'required|numeric|min:1',
            'category' => 'required',
            'priority' => 'required',
        ], [
            // Custom validation messages
            'gadget_name.required' => 'Please provide the gadget name.',
            'price.numeric' => 'The price must be a valid number.',
            'priority.required' => 'Please select a priority level.',
        ]);

        // Handle the form submission (e.g., saving data to database)

        return back()->with('success', 'Gadget added successfully!');
    }
}