@extends('layout.layout')

@section('title', 'Admin Dashboard')

@section('script')

@endsection

@section('content')
<div class="w-full h-full">
    @include('admin.partials.navbar')


    <h1>this is admin</h1>
    <!-- @if (auth()->check() && auth()->user()->is_new)
        @include('settings.change-password')
    @endif -->
</div>

@endsection
