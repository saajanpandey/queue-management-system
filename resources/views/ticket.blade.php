@extends('layouts.layout')
@section('title')
    {{ 'Create A Ticket' }}
@endsection


@section('contents')
    <div class="container-fluid d-flex justify-content-center mt-10">
        <div class="card w-100" style="max-width: 600px;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Create Ticket</span>
                <button type="button" class="btn-close" aria-label="Close"></button>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert theme-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('tickets.save') }}">
                    @csrf

                    <div class="row mb-3">
                        <label class="sm:col-2 col-form-label">Customer Name</label>
                        <div class="sm:col-10">
                            <input type="text" class="form-control" name="customer_name" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-solid theme-primary">
                        Create Ticket
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
