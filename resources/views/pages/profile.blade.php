@extends('layouts.app', ['active' => 'profile'])
@section('title', 'Profile — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">Account / Profile</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">My Profile</h1></div>
    <div class="card" style="padding:24px;max-width:560px;display:flex;flex-direction:column;gap:14px">
        @if($user)
            <div style="display:flex;align-items:center;gap:14px">
                <span style="width:52px;height:52px;border-radius:999px;background:#EEF0FF;color:#4338CA;font-size:18px;font-weight:700;display:inline-flex;align-items:center;justify-content:center">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                <div>
                    <div class="h" style="font-size:20px;font-weight:700">{{ $user->name }}</div>
                    <div class="muted" style="font-size:13px">{{ $user->email }} · <span class="pill" style="background:#EEF0FF;color:#4338CA">{{ strtoupper(str_replace('_', ' ', $user->role)) }}</span></div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin-top:8px">
                @csrf
                <button type="submit" class="btn">Sign out</button>
            </form>
        @else
            <p class="muted" style="margin:0">You are browsing as a guest. <a href="{{ route('login') }}">Sign in</a> to view your profile.</p>
        @endif
    </div>
@endsection
