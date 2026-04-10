@extends('layouts.app')

@section('title', 'Login - StellaParking')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 75vh">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">

            <div class="card-header text-center p-4 border-0" style="background-color: var(--parkir-navy)">
                <i class="fa-solid fa-square-parking fa-4x mb-2" style="color: var(--parkir-orange)"></i>
                <h4 class="text-white fw-bold mb-0" style="letter-spacing: 2px">STELLA PARKING</h4>
                <small class="text-light opacity-75">Silahkan login untuk memulai shift</small>
            </div>

            <div class="card-body p-4 p-md-5 bg-white">
                <form action="{{ route('login') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">
                            <i class="fa-solid fa-user me-1" style="color: var(--parkir-blue)"></i> Username
                        </label>
                        <input type="text" name="username" id="username" class="form-control form-control-lg bg-light border-0 shadow-sm" placeholder="Ketik username..." required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">
                            <i class="fa-solid fa-key me-1" style="color: var(--parkir-blue)"></i> Password
                        </label>
                        <input type="password" name="password" id="password" class="form-control form-control-lg bg-light border-0 shadow-sm" placeholder="Ketik password..." required>
                    </div>

                    <button type="submit" class="btn btn-parkir-action btn-lg w-100 mt-3 shadow-sm">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> MASUK SISTEM
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection