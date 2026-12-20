<table class="table table-bordered text-center">
    <thead class="table-light">
        <tr>
            <th>Ticket Number</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($tickets as $ticket)
            <tr>
                <th>{{ $ticket->ticket_number }}</th>
                <td>{{ $ticket->status_label }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="2">No tickets found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
