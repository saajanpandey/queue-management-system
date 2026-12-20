@extends('layouts.layout')

@section('title', 'Staff Login')

@section('contents')


    <div class="container-fluid min-vh-100 d-flex justify-content-center align-items-center bg-light">
        <div class="col-md-5 col-lg-4">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 p-md-5">

                    <!-- Title -->
                    <h3 class="text-center fw-bold mb-4">
                        Staff Login
                    </h3>

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="alert theme-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('staff.signin') }}">
                        @csrf

                        <!-- Email input -->
                        <div data-mdb-input-init class="form-outline mb-4">
                            <label class="form-label" for="form2Example1">
                                Email address
                            </label>
                            <input type="email" id="form2Example1" class="form-control mb-7" name="email" required />
                        </div>

                        <!-- Password input -->
                        <div data-mdb-input-init class="form-outline mb-4">
                            <label class="form-label" for="form2Example2">
                                Password
                            </label>
                            <input type="password" id="form2Example2" class="form-control" name="password" required />
                        </div>


                        <!-- Submit button -->
                        <button type="submit" class="btn btn-primary btn-block w-100 mb-4">
                            Sign in
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection
