<?php

namespace App\Http\Controllers;

use App\Events\TicketUpdateEvent;
use App\Http\Requests\LoginRequest;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Ticket::orderBy('created_at')
            ->get();
        return view('staff.index', compact('tickets'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $check = Ticket::where('status', 'serving')->first();

        if (!$check || $check->id == $id) {
            $ticket = Ticket::find($id);
            $ticket->update([
                'status' => $request->status,
                'updated_at' => Carbon::now()
            ]);

            broadcast(new TicketUpdateEvent($ticket));

            return redirect()->route('staff.index')->with([
                'success' => 'Status Changed Successfully',
            ]);
        } else {
            return redirect()->route('staff.index')->with([
                'error' => 'Please serve the previous customer',
            ]);
        }
    }

    //Refresh Ticket Table

    public function refresh(Request $request)
    {
        $query = Ticket::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tickets = $query->get();

        return view('staff.ticket-table', compact('tickets'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    // Staff Authentication

    public function login(LoginRequest $request)
    {

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];


        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('staff.index');
        }

        return back()->withErrors([
            'email' => 'Email or password does not match.',
        ])->onlyInput('email');
    }

    // Staff Account logout

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('staff.signin');
    }

    // Displays ticket by its status

    public function search(Request $request)
    {
        $tickets = Ticket::query()
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })->orderBy('created_at')
            ->get();

        return view('staff.index', compact('tickets'));
    }
}
