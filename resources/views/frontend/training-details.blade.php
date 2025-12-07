@extends('frontend.layouts.app')

@section('title','HR Advisor - Training Services')

@section('content')

<div class="container py-5">
    <h2>{{ $training->title }}</h2>
    <p>{{ $training->short_description }}</p>
    <p><strong>Fee:</strong> ${{ number_format($training->fee, 2) }}</p>
</div>

@endsection
