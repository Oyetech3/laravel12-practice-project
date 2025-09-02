@extends('layouts.app')

@section('styles')
<style>
    body {
        background-color: #f8f9fa;
        font-family: Arial, sans-serif;
    }



    .main-content {
        background-color: white;
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .main-content h1 {
        color: #1976d2;
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 30px;
    }

    .search-container {
        margin-bottom: 30px;
    }

    .search-input {
        border: 2px solid #e0e0e0;
        border-radius: 5px 0 0 5px;
        padding: 12px 15px;
        font-size: 16px;
        border-right: none;
    }

    .search-input:focus {
        border-color: #1976d2;
        outline: none;
        box-shadow: none;
    }

    .search-btn {
        background-color: #1976d2;
        border: 2px solid #1976d2;
        color: white;
        padding: 12px 25px;
        border-radius: 0 5px 5px 0;
        font-weight: 500;
        transition: background-color 0.3s;
    }

    .search-btn:hover {
        background-color: #1565c0;
        border-color: #1565c0;
    }

    .teachers-table {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .teachers-table thead {
        background: linear-gradient(135deg, #1976d2, #1565c0);
    }

    .teachers-table thead th {
        color: white;
        font-weight: 600;
        padding: 15px;
        border: none;
        text-align: center;
    }

    .teachers-table tbody td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid #e0e0e0;
        vertical-align: middle;
    }

    .teachers-table tbody tr:hover {
        background-color: #f5f5f5;
    }



    .action-btn {
        padding: 6px 12px;
        margin: 0 2px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-view {
        background-color: #17a2b8;
        color: white;
    }

    .btn-edit {
        background-color: #ffc107;
        color: #212529;
    }

    .btn-delete {
        background-color: #dc3545;
        color: white;
    }

    .action-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    .action {
        display: flex
    }
</style>

@endsection

@section('content')
    <div class="main-content">
        <h1>Teachers</h1>

        <!-- Search Bar -->
        <div class="search-container">
            <form method="GET" action="" class="d-flex">
                <input type="text" name="search" class="form-control search-input" placeholder="Search" value="{{ request('search') }}">
                <button type="submit" class="btn search-btn">Search</button>
            </form>
            <a href="{{ url('/teacher/add') }}" class="btn search-btn">Add teacher</a>
        </div>

        <!-- teachers Table -->
        <div class="table-responsive">
            <table class="table teachers-table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers ?? [] as $teacher)
                    <tr>
                        <td>
                            @if ($teacher->image)
                            <img style="width: 50px; height:50px;" src="{{ asset('storage/' . $teacher->image) }}" />
                            @endif
                        </td>
                        <td>{{ $teacher->id }}</td>
                        <td>{{ $teacher->name }}</td>
                        <td>{{ $teacher->email }}</td>
                        <td>{{ $teacher->age }}</td>
                        <td class="action">
                            <a href="{{ url('/teacher/edit', $teacher->id) }}" class="action-btn btn-edit">Edit</a>
                            <form method="POST" action="{{ url('/teacher/delete', $teacher->id) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-muted">No teachers found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(isset($teachers) && method_exists($teachers, 'links'))
        <div class="d-flex justify-content-center mt-4">
            {{ $teachers->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
@endsection
