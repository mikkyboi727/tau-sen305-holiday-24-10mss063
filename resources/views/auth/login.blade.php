@extends('layouts.app')

@section('content')
<h1 class="h3">Log in</h1>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
    <button class="btn btn-dark">Log in</button>
</form>
@endsection
