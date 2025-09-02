@extends('layouts.app')

@section('content')

<x-errors-component />

<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <h1>Student Registration</h1>
    </div>

    <!-- Registration Form -->
    <form method="POST" action="{{ url('/student/create') }}" class="registration-form" enctype="multipart/form-data">
        @csrf

        <!-- Name Field -->
        <div class="form-group">
            <label for="name" class="form-label">Name</label>
            <input type="text"
                   class="form-control @error('name') is-invalid @enderror"
                   id="name"
                   name="name"
                   value="{{ old('name') }}"
                   >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email Field -->
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Age Field -->
        <div class="form-group">
            <label for="age" class="form-label">Age</label>
            <input type="number"
                   class="form-control @error('age') is-invalid @enderror"
                   id="age"
                   name="age"
                   value="{{ old('age') }}"
                   min="1"
                   max="100"
                   >
            @error('age')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Date of Birth Field -->
        <div class="form-group">
            <label for="date_of_birth" class="form-label">Date of Birth</label>
            <input type="date"
                   class="form-control @error('date_of_birth') is-invalid @enderror"
                   id="date_of_birth"
                   name="date_of_birth"
                   value="{{ old('date_of_birth') }}"
                   >
            @error('date_of_birth')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Gender Field -->
        <div class="form-group">
            <label class="form-label">Gender</label>
            <div class="radio-group">
                <div class="form-check">
                    <input class="form-check-input @error('gender') is-invalid @enderror"
                           type="radio"
                           name="gender"
                           id="male"
                           value="m"
                           {{ old('gender') == 'male' ? 'checked' : '' }}
                           >
                    <label class="form-check-label" for="male">Male</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input @error('gender') is-invalid @enderror"
                           type="radio"
                           name="gender"
                           id="female"
                           value="f"
                           {{ old('gender') == 'female' ? 'checked' : '' }}
                           >
                    <label class="form-check-label" for="female">Female</label>
                </div>
            </div>
            @error('gender')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Score Field -->
        <div class="form-group">
            <label for="score" class="form-label">Score</label>
            <input type="number"
                   class="form-control @error('score') is-invalid @enderror"
                   id="score"
                   name="score"
                   value="{{ old('score', 0) }}"
                   min="0"
                   max="100"
                   >
            @error('score')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="image" class="form-label">Score</label>
            <input type="file"
                   class="form-control @error('image') is-invalid @enderror"
                   id="image"
                   name="image"
                   accept="image/*"
                   >
            @error('file')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="form-group">
            <button type="submit" class="btn btn-submit">Submit</button>
            <a href="" class="btn btn-cancel">Cancel</a>
        </div>
    </form>
</div>

@endsection

@section('styles')
<style>
    .main-content {
        background-color: white;
        border-radius: 8px;
        padding: 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .page-header {
        background: linear-gradient(135deg, #1976d2, #1565c0);
        color: white;
        padding: 20px 30px;
        margin: 0;
    }

    .page-header h1 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }

    .registration-form {
        padding: 30px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: 500;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 5px;
        font-size: 14px;
        transition: border-color 0.3s ease;
        background-color: #f8f9fa;
    }

    .form-control:focus {
        outline: none;
        border-color: #1976d2;
        background-color: white;
        box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.1);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        display: block;
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
    }

    .radio-group {
        display: flex;
        gap: 20px;
        margin-top: 8px;
    }

    .form-check {
        display: flex;
        align-items: center;
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        margin-right: 8px;
        accent-color: #1976d2;
    }

    .form-check-label {
        color: #555;
        font-size: 14px;
        font-weight: normal;
        margin-bottom: 0;
        cursor: pointer;
    }

    .btn {
        padding: 12px 25px;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        margin-right: 10px;
    }

    .btn-submit {
        background-color: #28a745;
        color: white;
    }

    .btn-submit:hover {
        background-color: #218838;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
    }

    .btn-cancel {
        background-color: #6c757d;
        color: white;
    }

    .btn-cancel:hover {
        background-color: #5a6268;
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .registration-form {
            padding: 20px;
        }

        .radio-group {
            flex-direction: column;
            gap: 10px;
        }

        .btn {
            width: 100%;
            margin-right: 0;
            margin-bottom: 10px;
        }
    }
</style>
@endsection
