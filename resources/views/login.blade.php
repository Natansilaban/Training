@extends('layout.app')
@section('content')


    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-5">

                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-1">Sign In</h5>
                        <p class="text-muted mb-4">Masuk ke akun kamu</p>

                        <form>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" placeholder="email@contoh.com">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" class="form-control" placeholder="••••••••">
                            </div>
                            <button type="submit" class="btn btn-warning w-100">Masuk</button>
                        </form>

                        <p class="text-center text-muted mt-3 mb-0">
                            Belum punya akun? <a href="#" class="text-dark fw-semibold">Daftar</a>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection