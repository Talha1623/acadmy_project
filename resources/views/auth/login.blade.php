@extends('layouts.auth')

@section('content')
    <section class="card">
        <h1 class="heading">Fixit Skills Center POS</h1>
        <p class="subheading">Sign in to continue</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <label class="label" for="email">Email</label>
            <input
                id="email"
                class="input"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                autofocus
            >

            <label class="label" for="password">Password</label>
            <input
                id="password"
                class="input"
                type="password"
                name="password"
                required
                autocomplete="current-password"
            >

            <div class="row">
                <label class="checkbox" for="remember">
                    <input id="remember" type="checkbox" name="remember" value="1">
                    Remember me
                </label>
            </div>

            <button class="button" type="submit">Login</button>
        </form>
    </section>
@endsection
