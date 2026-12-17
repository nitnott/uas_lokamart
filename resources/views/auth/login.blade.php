@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<h1 class="h4 mb-3">Masuk</h1>
<form method="POST" action="{{ route('login') }}" class="card card-body col-md-6">
@csrf 
<label class="form-label" for="email">Email</label>
<input class="form-control mb-3" id="email" name="email" type="email" value="{{ old('email') }}">
<label class="form-label" for="password">Password</label>
<input class="form-control mb-3" id="password" name="password" type="password" value="">
<button class="btn btn-success">Masuk</button>
</form>
<p class="mt-3"><a href="{{ route('register') }}">Daftar akun baru</a></p>
@endsection
