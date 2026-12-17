@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<h1 class="h4 mb-3">Daftar</h1>
<form method="POST" action="{{ route('register') }}" class="card card-body col-md-6">
@csrf 
<label class="form-label" for="name">Nama</label>
<input class="form-control mb-3" id="name" name="name" type="text" value="{{ old('name') }}">
<label class="form-label" for="email">Email</label>
<input class="form-control mb-3" id="email" name="email" type="email" value="{{ old('email') }}">
<label class="form-label" for="password">Password</label>
<input class="form-control mb-3" id="password" name="password" type="password" value="">
<label class="form-label" for="password_confirmation">Ulangi Password</label>
<input class="form-control mb-3" id="password_confirmation" name="password_confirmation" type="password" value="">
<button class="btn btn-success">Daftar</button>
</form>
@endsection
