@extends('layouts.guest')

@section('content')
<div class="text-center mb-6 sm:mb-8">
    <img src="{{ asset('images/logo.png') }}" alt="BUKAKA Logo" class="h-14 sm:h-16 md:h-20 w-auto mx-auto mb-4 sm:mb-6">
    <h2 class="text-xl sm:text-2xl md:text-3xl font-semibold mb-2" style="color: #0066B3;">Verify Your Identity</h2>
    <p class="text-xs sm:text-sm md:text-base px-2" style="color: #6B7280;">Enter the 6-digit OTP code sent to your email</p>
</div>

@if (session('success'))
    <div class="mb-4 p-3 sm:p-4 bg-green-50 border border-green-200 rounded-lg sm:rounded-xl flex items-center">
        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-green-500 mr-2 sm:mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <span class="text-green-700 font-medium text-xs sm:text-sm">{{ session('success') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 p-3 sm:p-4 bg-red-50 border border-red-200 rounded-lg sm:rounded-xl">
        <ul class="list-disc list-inside text-red-700 text-xs sm:text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('otp.verify.post') }}">
    @csrf

    <div class="mb-6">
        <label for="otp" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">OTP Code</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-2 sm:pl-3 flex items-center pointer-events-none">
                <svg class="h-4 w-4 sm:h-5 sm:w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <input id="otp" type="text" name="otp" maxlength="6" pattern="[0-9]{6}" required autofocus class="block w-full pl-8 sm:pl-10 pr-3 py-2.5 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent text-center text-xl sm:text-2xl tracking-widest font-bold" style="background-color: #F9FAFB;" placeholder="000000">
        </div>
        <p class="mt-2 text-xs text-gray-500"> Code expires in 5 minutes</p>
    </div>

    <button type="submit" class="w-full text-white text-sm sm:text-base font-semibold py-2.5 sm:py-3 md:py-3.5 px-4 rounded-lg transition duration-150 ease-in-out mb-4 hover:shadow-lg" style="background-color: #0066B3;" onmouseover="this.style.backgroundColor='#004B87'" onmouseout="this.style.backgroundColor='#0066B3'">
        Verify OTP
    </button>
</form>

<div class="text-center mt-4">
    <p class="text-xs sm:text-sm text-gray-600 mb-2">Didn't receive the code?</p>
    <form method="POST" action="{{ route('otp.resend') }}" class="inline">
        @csrf
        <button type="submit" class="text-xs sm:text-sm font-semibold hover:underline" style="color: #0066B3;">
            Resend OTP
        </button>
    </form>
    <span class="text-gray-400 mx-1 sm:mx-2 text-xs sm:text-sm">|</span>
    <a href="{{ route('login') }}" class="text-xs sm:text-sm font-semibold hover:underline" style="color: #0066B3;">
        Back to Login
    </a>
</div>

<style>
    input:focus {
        outline: none;
        border-color: #0066B3;
    }
</style>

<script>
    document.getElementById('otp').focus();

    document.getElementById('otp').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
</script>

@endsection
