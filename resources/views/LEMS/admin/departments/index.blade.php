@extends('LEMS.master')
@section('title', 'All Department')
@section('content')
    <div class="container">
        <h1>Departments</h1>

        <a href="{{ route('departments.create') }}" class="btn btn-primary">Create New Department</a>

        @if (session('success'))
            <div class="alert alert-success mt-3">
                {{ session('success') }}
            </div>
        @endif

        <table class="table mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Contact Email</th>
                    <th>Contact Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($departments as $department)
                    <tr>
                        <td>{{ $department->id }}</td>
                        <td>{{ $department->name }}</td>
                        <td>{{ $department->description }}</td>
                        <td>{{ $department->contact_email }}</td>
                        <td>{{ $department->contact_phone }}</td>
                        <td>
                            <div class="icon-container">
                                <a href="{{ route('departments.show', $department->id) }}" class="btn text-info btn-sm">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                                <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-sm text-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('departments.destroy', $department->id) }}" method="POST" style="display: inline;">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit" class="btn btn-sm text-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
