@extends('layouts.app')

@section('title', 'Issuance Details')

@section('content')
<h1>Issuance Details</h1>
<p><strong>Book:</strong> {{ $issuance->book->title }}</p>
<p><strong>Member:</strong> {{ $issuance->member->name }}</p>
<p><strong>Issued Date:</strong> {{ $issuance->issued_date }}</p>
<p><strong>Due Date:</strong> {{ $issuance->due_date }}</p>
<p><strong>Returned Date:</strong> {{ $issuance->returned_date }}</p>
<p><strong>Status:</strong> {{ $issuance->status }}</p>
<a href="{{ route('issuances.index') }}" class="btn btn-secondary">Back</a>
@endsection
