<table class="table table-bordered text-center">
    <thead class="table-light">
        <tr>
            <th>Ticket Number</th>
            <th>Customer Name</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($tickets as $ticket)
            <tr>
                <td>{{ $ticket->ticket_number }}</td>
                <td>{{ $ticket->customer_name }}</td>
                <td>{{ $ticket->status_label }}</td>
                <td>
                    <div class="d-flex align-items-center gap-2 flex-nowrap">
                        @if ($ticket->status != 'completed')
                            @if ($ticket->status != 'serving')
                                <form action="{{ route('staff.update', $ticket->id) }}" method="POST">
                                    @method('PUT')
                                    @csrf
                                    <input type="hidden" value="serving" name="status">
                                    <button class="btn-solid theme-primary" type="submit">
                                        Call The Customer
                                    </button>
                                </form>
                            @endif
                            @if ($ticket->status != 'waiting')
                                <form action="{{ route('staff.update', $ticket->id) }}" method="POST">
                                    @method('PUT')
                                    @csrf
                                    <input type="hidden" value="completed" name="status">
                                    <button class="btn-solid theme-success" type="submit">
                                        Completed
                                    </button>
                                </form>
                            @endif
                            @if ($ticket->status != 'serving' && $ticket->status != 'skipped')
                                <form action="{{ route('staff.update', $ticket->id) }}" method="POST">
                                    @method('PUT')
                                    @csrf
                                    <input type="hidden" value="skipped" name="status">
                                    <button class="btn-solid theme-secondary" type="submit">
                                        Skip
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No tickets found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
