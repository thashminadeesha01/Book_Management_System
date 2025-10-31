@extends('layouts.app')

@section('title', 'Book Issuances')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Book Issuances</h1>
    <a href="{{ route('issuances.create') }}" class="btn btn-primary shadow-sm">
        📖 Issue Book
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover table-bordered align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Book</th>
                <th>Member</th>
                <th>Issued Date</th>
                <th>Due Date</th>
                <th>Returned Date</th>
                <th>Status</th>
                <th style="width: 200px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($issuances as $issuance)
            <tr>
                <td>{{ $issuance->id }}</td>
                <td>{{ $issuance->book ? $issuance->book->title : 'N/A' }}</td>
                <td>{{ $issuance->member ? $issuance->member->name : 'N/A' }}</td>
                <td>{{ $issuance->issued_date }}</td>
                <td>{{ $issuance->due_date }}</td>
                <td>{{ $issuance->returned_date }}</td>
                <td>{{ $issuance->status }}</td>
                <td>
                    @if($issuance->status === 'issued')
                    <form action="{{ route('issuances.return', $issuance) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Return</button>
                    </form>
                    @endif
                    <a href="{{ route('issuances.show', $issuance) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('issuances.edit', $issuance) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('issuances.destroy', $issuance) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
