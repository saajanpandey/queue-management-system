<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketRequest;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Display the showed ticket
    public function index()
    {
        $tickets = Ticket::whereIn('status', ['waiting', 'serving'])->orderBy('created_at')
            ->get();
        return view('index', compact('tickets'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ticket');
    }

    /**
     * Store a newly created resource in storage.
     */
    // Store the created ticket in database
    public function store(TicketRequest $request)
    {
        if ($request->hasSession() && $request->session()->has('errors')) {
            return back()->with('error', 'Invalid Customer Name.');
        }
        $nextNumber = ((int) Ticket::max('id')) + 10;
        $data = [
            'ticket_number' => 'A' . $nextNumber,
            'customer_name' => $request->customer_name,
            'status' => 'waiting',
        ];

        Ticket::create($data);

        return redirect()->route('tickets.index')->with('success', 'New ticket created.');
    }

    // Refresh the ticket table

    public function refresh()
    {
        $tickets = Ticket::latest()->get();

        return view('tickets-table', compact('tickets'));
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
