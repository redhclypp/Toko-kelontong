@extends('layouts.auth', ['title' => 'Login'])

@section('content')
<div class="flex flex-col md:flex-row min-h-screen bg-[#3d34ff]"> {{-- tambahin bg biru di container utama --}}
    {{-- kiri --}}
    <div class="flex flex-col justify-center w-full md:w-1/2 bg-lime-300 p-10 rounded-tr-[80px] md:rounded-br-[80px]">
        <h1 class="text-5xl font-extrabold text-black mb-8">SIGN IN</h1>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf

            {{-- username --}}
            <div>
                <label for="username" class="text-sm font-semibold text-black">USERNAME</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}"
                    class="w-full mt-1 px-4 py-3 bg-white rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-lime-400"
                    placeholder="Enter your username" required>
                @error('username')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- password --}}
            <div>
                <label for="password" class="text-sm font-semibold text-black">PASSWORD</label>
                <input type="password" id="password" name="password"
                    class="w-full mt-1 px-4 py-3 bg-white rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-lime-400"
                    placeholder="Enter your password" required>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- forgot password --}}
            <div class="flex justify-end">
                <a href="#" class="text-sm text-black hover:underline">Forgot Password?</a>
            </div>

            {{-- tombol --}}
            <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-full transition duration-200">
                SIGN IN
            </button>
        </form>

        {{-- signup --}}
        <p class="text-center text-sm text-black mt-4">
            Don't Have an account?
            <a href="{{ route('register') }}" class="font-semibold hover:underline">Sign up now!</a>
        </p>
    </div>

    {{-- kanan --}}
    <div class="hidden md:flex justify-center items-center w-1/2 bg-[#3d34ff]">
        <img src="{{ asset('images/MASKOT.png') }}" alt="Character" class="w-3/4 max-w-md object-contain">
    </div>
</div>
@endsection
