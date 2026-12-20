@extends('layouts.layout')

@section('title', 'Staff Dashboard')

@section('reload')
    <meta http-equiv="refresh" content="4" />
@endsection

@section('contents')
    <div class="container mt-10">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                {{-- Status Dropdown --}}

                <form method="GET" action="{{ route('tickets.search') }}" class="mb-3">
                    <div class="dropdown">
                        <select name="status" class="form-select" onchange="this.form.submit()" style="width: 200px;">

                            <option value="">All Statuses</option>
                            <option value="waiting" {{ request('status') == 'waiting' ? 'selected' : '' }}>
                                Waiting
                            </option>
                            <option value="serving" {{ request('status') == 'serving' ? 'selected' : '' }}>
                                Serving
                            </option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>
                            <option value="skipped" {{ request('status') == 'skipped' ? 'selected' : '' }}>
                                Skipped
                            </option>
                        </select>
                    </div>

                </form>
                {{-- Table Start --}}
                <div id="staff-ticket-table">
                    @include('staff.ticket-table')
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function refreshStaffTickets() {

            const status = document.querySelector('select[name="status"]').value;

            const url = new URL(
                "{{ route('staff.tickets.refresh') }}",
                window.location.origin
            );

            if (status) {
                url.searchParams.set('status', status);
            }

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to refresh tickets');
                    }

                    return response.text();
                })
                .then(html => {
                    document.getElementById('staff-ticket-table').innerHTML = html;
                })
                .catch(error => {
                    console.error('Polling error:', error);
                });
        }

        // Automatically refresh every 4 seconds
        setInterval(refreshStaffTickets, 4000);
    </script>
@endsection
