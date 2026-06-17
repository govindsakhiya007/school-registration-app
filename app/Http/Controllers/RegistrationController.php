<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\CreateRegistrationForm;
use App\Models\Registration;
use App\Models\Country;

class RegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::orderBy('name')->get();

        return view('school.create', compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRegistrationForm $request)
    {
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);

        Registration::create($data);

        return redirect()->back()->with(['success' => true, 'message' => 'Employee registration created successfully.']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Registration $registration)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Registration $registration)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Registration $registration)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Registration $registration)
    {
        //
    }
}
