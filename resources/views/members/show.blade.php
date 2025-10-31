@extends('layouts.app')

@section('title', 'Member Details')

@section('content')
<h1>Member Details</h1>
<p><strong>Name:</strong> {{ $member->name }}</p>
<p><strong>Email:</strong> {{ $member->email }}</p>
<p><strong>Phone:</strong> {{ $member->phone }}</p>
<p><strong>Membership Date:</strong> {{ $member->membership_date }}</p>
<a href="{{ route('members.index') }}" class="btn btn-secondary">Back</a>
@endsection
