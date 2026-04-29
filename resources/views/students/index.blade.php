@extends('layouts.app')

@section('title', 'Students List')
@section('content') 
<div class="container mt-4">
    <h2 class="mb-4 text-white">Student List</h2>
    <a href="{{ route('students.create')}}" class="btn btn-outline-info mb-3">Add Student</a>
    @session('success')
        <div class="alert alert-success alert-dismissble fade show" role="alert">
        <strong>Success!</strong> {{ $value }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endsession
    <table class="table table-bordered table-dark table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

            @forelse ($students as $student)
                

            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>
                    <a href="{{ route('students.show', $student->id) }}" class="btn btn-outline-warning">View</a>
                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-outline-info">Edit</a>
                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger"
                        onclick="return confirm('Are you sure')"
                        >Delete</button>
                    </form>
{{-- 
                    <button type="button" 
                            class="btn btn-outline-danger delete-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteStudentModal"
                            data-url="{{ route('students.destroy', $student->id) }}">
                        Delete
                    </button> --}}

                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{--  pagination links --}}
    <div class="d-flex justify-content-end mt-4">
        {{ $students->links('vendor.pagination.bootstrap-5-dark') }}
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteStudentModal" tabindex="-1" >
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white border border-danger rounded">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteStudentModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this student?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteStudentForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection



