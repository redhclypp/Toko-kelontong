@extends('layouts.auth', ['title' => 'Register'])

@section('content')
<div class="flex flex-col md:flex-row min-h-screen bg-[#3d34ff] overflow-hidden">
    {{-- kiri --}}
    <div class="hidden md:flex justify-center items-center w-1/2 bg-[#3d34ff] rounded-tl-[80px] rounded-bl-[80px] overflow-hidden">
        <img src="{{ asset('images/MASKOT.png') }}" alt="Character" class="w-3/4 max-w-md object-contain">
    </div>

    {{-- kanan --}}
    <div class="flex flex-col justify-center w-full md:w-1/2 bg-lime-300 p-10 rounded-tl-[80px] rounded-bl-[80px] overflow-hidden ml-auto">
    <h1 class="text-5xl font-extrabold text-black mb-8">SIGN UP</h1>

        <form action="{{ route('register') }}" method="POST" class="space-y-5">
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

            {{-- confirm password --}}
            <div>
                <label for="password_confirmation" class="text-sm font-semibold text-black">CONFIRM PASSWORD</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    class="w-full mt-1 px-4 py-3 bg-white rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-lime-400"
                    placeholder="Confirm your password" required>
                @error('password_confirmation')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- tombol --}}
            <button type="submit"
                class="w-full bg-[#3d34ff] hover:bg-[#2d24ef] text-white font-bold py-3 rounded-full transition duration-200">
                SIGN UP
            </button>
        </form>

        {{-- signin --}}
        <p class="text-center text-sm text-black mt-4">
            Have an account?
            <a href="{{ route('login') }}" class="font-semibold hover:underline">Sign in now</a>
        </p>
    </div>
</div>
@endsection

