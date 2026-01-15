@extends('LEMS.master')
@section('title', 'Create Employees')
@section('content')

<h3>Create Employees</h3>
<form action="{{ route('employees.store') }}" method="POST">
    @csrf
    <div class="form-floating mb-3">
        <label for="name">Name</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Name">
        @error('name')
        <small class="invalid-feedback">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-floating mb-3">
        <label for="email">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Your email">
        @error('email')
        <small class="invalid-feedback">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-floating mb-3">
        <label for="password">Password</label>
        <input type="password" class="form-control  @error('password') is-invalid @enderror" id="password" name="password" placeholder="Your password">
        @error('password')
        <small class="invalid-feedback">{{ $message }}</small>
        @enderror
    </div>
    <div class="form-group">
        <label for="">Department</label>
        <select name="department_id" class="form-control form-select">
            <option value="">Primary</option>
            @foreach($depts as $dept)
            <option value="{{$dept->id}}" @selected(old('department_id', $dept->department_id)==$dept->id)>{{$dept->name}}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Create Employee</button>
</form>

@endsection
