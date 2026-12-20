@extends('layouts.layout')
@section('title')
    {{ 'Queue Management System' }}
@endsection

@section('reload')
    <meta http-equiv="refresh" content="4" />
@endsection

@section('contents')
    <div class="container mt-4">

        <!-- Top right button -->
        <div class="d-flex justify-content-end mb-3">
            <a type="button" class="btn-solid theme-primary" href="{{ route('ticket.form') }}">
                Create Ticket
            </a>
        </div>

        <!-- Centered table -->
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div id="ticket-table">
                    @include('tickets-table')
                </div>
            </div>
        </div>

    </div>
@endsection


@section('scripts')
    <script>
        function refreshTickets() {
            fetch("{{ route('tickets.refresh') }}")
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to refresh tickets');
                    }
                    return response.text();
                })
                .then(html => {
                    document.getElementById('ticket-table').innerHTML = html;
                })
                .catch(error => {
                    console.error('Polling error:', error);
                });
        }

        // Refresh every 4 seconds
        setInterval(refreshTickets, 4000);
    </script>
@endsection
