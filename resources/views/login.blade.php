@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="height:70vh;">
  <form action="{{ route('dashboard') }}" method="get" class="bg-white p-4 rounded shadow" style="width:300px;">
    <h4 class="text-center mb-3">Login Chocoffey</h4>
    <div class="mb-3">
      <label for="username" class="form-label">Username</label>
      <input type="text" class="form-control" id="username" name="username" required>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <button type="submit" class="btn w-100 text-white" style="background-color:#4E342E;">Login</button>
  </form>
</div>
@endsection
