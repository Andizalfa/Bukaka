@extends('layouts.guest')

@section('content')
<div class="text-center mb-8">
    <img src="{{ asset('images/logo.png') }}" alt="BUKAKA Logo" class="h-20 w-auto mx-auto mb-6">
    <h2 class="text-2xl font-semibold mb-2" style="color: #0066B3;">Verify Your Identity</h2>
    <p class="text-sm" style="color: #6B7280;">Enter the 6-digit OTP code sent to your email</p>
</div>

@if (session('success'))
    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center">
        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <span class="text-green-700 font-medium">{{ session('success') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl">
        <ul class="list-disc list-inside text-red-700">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('otp.verify.post') }}">
    @csrf

    <div class="mb-6">
        <label for="otp" class="block text-sm font-semibold text-gray-700 mb-2">OTP Code</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <input id="otp" type="text" name="otp" maxlength="6" pattern="[0-9]{6}" required autofocus class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent text-center text-2xl tracking-widest font-bold" style="background-color: #F9FAFB;" placeholder="000000">
        </div>
        <p class="mt-2 text-xs text-gray-500"> Code expires in 5 minutes</p>
    </div>

    <button type="submit" class="w-full text-white font-semibold py-3.5 px-4 rounded-lg transition duration-150 ease-in-out mb-4" style="background-color: #0066B3;" onmouseover="this.style.backgroundColor='#004B87'" onmouseout="this.style.backgroundColor='#0066B3'">
        Verify OTP
    </button>
</form>

<div class="text-center mt-4">
    <p class="text-sm text-gray-600 mb-2">Didn't receive the code?</p>
    <form method="POST" action="{{ route('otp.resend') }}" class="inline">
        @csrf
        <button type="submit" class="text-sm font-semibold hover:underline" style="color: #0066B3;">
            Resend OTP
        </button>
    </form>
    <span class="text-gray-400 mx-2">|</span>
    <a href="{{ route('login') }}" class="text-sm font-semibold hover:underline" style="color: #0066B3;">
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
