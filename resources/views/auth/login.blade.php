@extends('layouts.app')

@section('content')
<div class="card mx-auto p-4 shadow-sm" style="max-width:380px">
    <h3 class="text-center mb-3">Login</h3>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label class="form-label">Username</label>
        <input type="text" name="username" value="{{ old('username') }}" class="form-control mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control mb-3">
        <button class="btn w-100 text-white" style="background:#a3466c">Masuk</button>
    </form>
</div>
@endsection