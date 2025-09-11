<?php

namespace App\Http\Controllers;

use App\Models\Passenger;
use Illuminate\Http\Request;

class PassengerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $passengers = Passenger::all();
        return view('profile.passangerlisting', compact('passengers'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('profile.passangerstore');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $request->validate([
        
            'name'     => 'required|string|max:255',
            'Address'  => 'required|string|max:255',
           'email' => 'required|email|unique:passanger,email',
            'PhoneNumber'    => 'required|string|max:20',
      ]);
      Passenger::create($request->all());
      return redirect()->route('passengers.index')
                 ->with('success','Passenger created successfully');

        }

    /**
     * Display the specified resource.
     */
    public function show(Passenger $passenger)
    {
       $passengers = Passenger::all();
        return view('profile.passangerlisting', compact('passengers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Passenger $passenger)
    {
       $passengers = Passenger::all();
        return view('profile.passangerstore', compact('passengers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Passenger $passenger)
    {
        $request->validate([
        
            'name'     => 'required|string|max:255',
            'Address'  => 'required|string|max:255',
           'email' => 'required|email',
            'PhoneNumber'    => 'required|string|max:20',
      ]);
      Passenger::create($request->only('name','email','Address','PhoneNumber'));
      return redirect()->route('passengers.index')
                 ->with('success','Passenger created successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Passenger $passenger)
    {
       $passenger->delete();
       return redirect()->route('passengers.index')
       ->with('success','Passenger deleted successfully');



    }


    public function deleted(){
        $deletedPassengers = Passenger::onlyTrashed()->get();
        return view('profile.deletepassanger',compact('deletedPassengers'));
    }

    public function restore($id){
        $passenger = Passenger::withTrashed()->find($id);
        $passenger->restore();
        
        return redirect()->route('passengers.deleted')
                 ->with('success','Passenger restored successfully');

 
    }


    public function forceDelete($id)
    {
        $passenger = Passenger::withTrashed()->find($id);
        $passenger->forceDelete();
        
        return redirect()->route('passengers.deleted')
                         ->with('success', 'Passenger permanently deleted');
    }
}



