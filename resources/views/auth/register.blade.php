@extends('components.layouts.app')

@section('title', 'Register')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-20 bg-gray-50">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Create your account</h1>
            <p class="text-gray-600 mt-2">Track orders and manage your profile.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" />
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                       class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" />
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" />
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" />
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-black py-4 rounded-xl shadow-lg transition-colors uppercase tracking-widest text-sm">
                Register
            </button>

            <p class="text-sm text-gray-600 text-center pt-2">
                Already registered?
                <a href="{{ route('login') }}" class="font-bold text-primary hover:text-primary-dark">Login</a>
            </p>

            <p class="text-xs text-gray-500 text-center">
                Vendors should register here:
                <a href="{{ route('vendor.register') }}" class="font-semibold text-gray-700 hover:text-primary">Vendor Registration</a>
            </p>
        </form>
    </div>
</div>
@endsection
