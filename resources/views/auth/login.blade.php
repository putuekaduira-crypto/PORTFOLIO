@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
<section class="project-form-section">
    <div class="form-wrapper" style="max-width:440px;">

        <div class="form-header">
            <span class="form-badge">ADMIN AREA</span>
            <h2>Login <span>Admin</span></h2>
            <p>Hanya pemilik portofolio yang bisa masuk.</p>
        </div>

        @if ($errors->any())
            <div class="form-errors" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="project-card-form">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-box">
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-box">
                    <input type="password" id="password" name="password" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ url('/home') }}" class="btn-cancel">Kembali</a>
                <button type="submit" class="btn-submit">
                    <span class="btn-text">Masuk</span>
                    <span class="btn-arrow">→</span>
                </button>
            </div>
        </form>
    </div>
</section>
@endsection