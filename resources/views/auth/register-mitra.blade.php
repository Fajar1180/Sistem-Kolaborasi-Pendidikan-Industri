@extends('layouts.guest')

@section('title', 'Daftar Mitra Industri')
@section('subtitle', 'Buat akun mitra untuk menawarkan program kolaborasi')

@section('content')
    @if (session('status'))
        <div class="mb-4 rounded bg-green-100 px-3 py-2 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('register-mitra.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium">Nama Kontak Person</label>
            <input id="name" name="name" type="text" placeholder="Nama lengkap" value="{{ old('name') }}" required autofocus
                   class="mt-1 w-full rounded border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="company" class="block text-sm font-medium">Nama Perusahaan</label>
            <input id="company" name="company" type="text" placeholder="PT. Nama Perusahaan" value="{{ old('company') }}" required
                   class="mt-1 w-full rounded border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
            @error('company')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium">Email Perusahaan</label>
            <input id="email" name="email" type="email" placeholder="email@perusahaan.com" value="{{ old('email') }}" required
                   class="mt-1 w-full rounded border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium">Nomor Telepon</label>
            <input id="phone" name="phone" type="tel" placeholder="081234567890" value="{{ old('phone') }}" required
                   class="mt-1 w-full rounded border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
            @error('phone')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium">Password</label>
            <input id="password" name="password" type="password" placeholder="Minimal 8 karakter" required
                   class="mt-1 w-full rounded border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi password" required
                   class="mt-1 w-full rounded border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
            @error('password_confirmation')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full rounded bg-green-600 px-4 py-2 font-medium text-white hover:bg-green-700">
            Daftar
        </button>

        <div class="border-t border-slate-200 pt-4">
            <p class="text-center text-sm text-slate-600">Sudah punya akun?</p>
            <div class="mt-2 text-center">
                <a href="{{ route('login') }}" class="block rounded bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Masuk
                </a>
            </div>
        </div>
    </form>
@endsection
