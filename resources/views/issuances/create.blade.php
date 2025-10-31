@extends('layouts.app')

@section('title', 'Issue Book')

@section('content')
<h1>Issue Book</h1>
<form action="{{ route('issuances.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="book_id" class="form-label">Book</label>
        <select class="form-select @error('book_id') is-invalid @enderror" id="book_id" name="book_id" required>
            <option value="">Select Book</option>
            @foreach($books as $book)
            <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                {{ $book->title }} (Stock: {{ $book->stock }})
            </option>
            @endforeach
        </select>
        @error('book_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="member_id" class="form-label">Member</label>
        <select class="form-select @error('member_id') is-invalid @enderror" id="member_id" name="member_id" required>
            <option value="">Select Member</option>
            @foreach($members as $member)
            <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                {{ $member->name }}
            </option>
            @endforeach
        </select>
        @error('member_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="issued_date" class="form-label">Issued Date</label>
        <input type="date" class="form-control @error('issued_date') is-invalid @enderror" id="issued_date" name="issued_date" value="{{ old('issued_date', now()->toDateString()) }}" required>
        @error('issued_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="due_date" class="form-label">Due Date</label>
        <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date') }}" required>
        @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <button type="submit" class="btn btn-primary">Issue Book</button>
    <a href="{{ route('issuances.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
