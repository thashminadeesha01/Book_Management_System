@extends('layouts.app')

@section('title', 'Edit Issuance')

@section('content')
<h1>Edit Issuance</h1>
<form action="{{ route('issuances.update', $issuance) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="book_id" class="form-label">Book</label>
        <select class="form-select @error('book_id') is-invalid @enderror" id="book_id" name="book_id" required>
            @foreach($books as $book)
            <option value="{{ $book->id }}" {{ old('book_id', $issuance->book_id) == $book->id ? 'selected' : '' }}>
                {{ $book->title }}
            </option>
            @endforeach
        </select>
        @error('book_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="member_id" class="form-label">Member</label>
        <select class="form-select @error('member_id') is-invalid @enderror" id="member_id" name="member_id" required>
            @foreach($members as $member)
            <option value="{{ $member->id }}" {{ old('member_id', $issuance->member_id) == $member->id ? 'selected' : '' }}>
                {{ $member->name }}
            </option>
            @endforeach
        </select>
        @error('member_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="issued_date" class="form-label">Issued Date</label>
        <input type="date" class="form-control @error('issued_date') is-invalid @enderror" id="issued_date" name="issued_date" value="{{ old('issued_date', $issuance->issued_date) }}" required>
        @error('issued_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="due_date" class="form-label">Due Date</label>
        <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date', $issuance->due_date) }}" required>
        @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="returned_date" class="form-label">Returned Date</label>
        <input type="date" class="form-control @error('returned_date') is-invalid @enderror" id="returned_date" name="returned_date" value="{{ old('returned_date', $issuance->returned_date) }}">
        @error('returned_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="issued" {{ old('status', $issuance->status) == 'issued' ? 'selected' : '' }}>Issued</option>
            <option value="returned" {{ old('status', $issuance->status) == 'returned' ? 'selected' : '' }}>Returned</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <button type="submit" class="btn btn-primary">Update Issuance</button>
    <a href="{{ route('issuances.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
