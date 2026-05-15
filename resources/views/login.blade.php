@extends('template')

@section('title', 'Login')

@section('content')
<div class="col-md-4">
    <div class="card">
        <div class="card-header text-center">
            <h4>Login</h4>
        </div>
        <div class="card-body">
            @if(session('msg'))
                <div class="alert alert-danger">
                    {{ session('msg') }}
                </div>
            @endif
            <form action="/login" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="em" class="form-label">Email</label>
                    <input type="email" name="em" id="em" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="pwd" class="form-label">Password</label>
                    <input type="password" name="pwd" id="pwd" class="form-control" required>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
