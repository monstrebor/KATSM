@extends('layout.layout')

@section('title', 'K.A.T.S.M Social Webpage')

@section('script')

@endsection

@section('content')
    <div class="w-full h-full">
        <div class="flex min-h-screen">
            <div
                class="w-1/2 bg-gradient-to-br from-indigo-200 to-violet-900 flex flex-col items-center justify-center p-10 text-white">
                <img src="https://i.pinimg.com/originals/47/99/85/479985255024e95053065e316d3222da.png" alt="business logo"
                    class="w-40 h-40 md:w-56 md:h-56 mb-6 object-contain drop-shadow-lg">

                <h1 class="text-4xl md:text-5xl font-bold mb-3 tracking-widest"
                    style="font-family: 'Montserrat', sans-serif;">
                    K A T S M
                </h1>

                <p class="text-lg md:text-xl text-violet-100 text-center max-w-md"
                    style="font-family: 'Open Sans', sans-serif;">
                    Kwento mo sa Abnoy na Tira ni Shawn Marion
                </p>
            </div>

            <div class="w-1/2 bg-white text-gray-800 flex flex-col items-center justify-center p-8">
                @include('layout.all-notif')

                <div class="w-full max-w-md">
                    <!-- Login Form -->
                    @include('home.login')

                    {{-- Register Form --}}
                    @include('home.register')
                </div>
            </div>
        </div>
    </div>
@endsection