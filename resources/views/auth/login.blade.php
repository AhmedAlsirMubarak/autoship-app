<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In · AutoShip Pro</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="antialiased bg-slate-900 min-h-screen flex items-center justify-center">
<div class="w-full max-w-md px-6">
    <div class="text-center mb-8">
        <div class="inline-flex items-center gap-3 mb-6">
            <div class="w-12 h-12 bg-amber-500 rounded-xl flex items-center justify-center shadow-lg">
                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/>
                </svg>
            </div>
            <span class="font-display font-bold text-white text-2xl">AutoShip Pro</span>
        </div>
        <h1 class="text-xl font-semibold text-white">Sign in to your account</h1>
        
    </div>

    <div class="bg-white rounded-2xl shadow-2xl p-8">
        @if($errors->any())
        <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div>
                <label class="form-label">Email Address</label>
                <input name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="form-input w-full">
            </div>
            <div>
                <label class="form-label">Password</label>
                <input name="password" type="password" required autocomplete="current-password" class="form-input w-full">
            </div>
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input name="remember" type="checkbox" class="w-4 h-4 rounded border-gray-300 text-amber-500">
                    <span class="text-sm text-gray-600">Remember me</span>
                </label>
                @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-amber-600 hover:text-amber-700 font-medium">Forgot password?</a>
                @endif
            </div>
            <button type="submit" class="w-full py-3 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl transition-colors shadow-sm">Sign In</button>
        </form>
    </div>
    <p class="text-center text-slate-500 text-xs mt-6">
        <a href="{{ route('website.home') }}" class="hover:text-slate-300 transition-colors">← Back to website</a>
    </p>
</div>
</body>
</html>
