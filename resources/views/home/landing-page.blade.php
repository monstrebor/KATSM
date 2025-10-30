@extends('layout.layout')

@section('title', 'Landing Page')

@section('script')

@endsection

@section('content')
    <div class="w-full min-h-screen bg-gray-50">
        @include('partials.landing-page-navbar')

        <div class="max-w-6xl mx-auto px-4 py-8">

            <div class="container mx-auto px-4 py-6">
                @include('layout.all-notif')
                <h2 class="text-2xl font-bold mb-6">KATSM Social Webpage</h2>


            </div>
        </div>
    </div>
@endsection