@extends('layout.app')
@section('content')

    <div class="container py-5">
        <h4 class="fw-bold mb-4">Keranjangku</h4>

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-3 col-md-2">
                                <img src="{{ asset('images/makancontoh.jpg') }}" alt="product" class="img-fluid rounded"
                                    style="aspect-ratio:1/1; object-fit:cover;">
                            </div>
                            <div class="col-9 col-md-6">
                                <p class="fw-semibold mb-1">Product Name</p>
                                <p class="text-muted small mb-0">Kategori: Makanan</p>
                            </div>
                            <div class="col-6 col-md-2 text-center">
                                <div class="input-group input-group-sm justify-content-center">
                                    <button class="btn btn-outline-secondary" type="button">-</button>
                                    <input type="text" class="form-control text-center" value="1" style="max-width:40px">
                                    <button class="btn btn-outline-secondary" type="button">+</button>
                                </div>
                            </div>
                            <div class="col-4 col-md-1 text-end">
                                <p class="fw-semibold mb-0">Rp 90rb</p>
                            </div>
                            <div class="col-2 col-md-1 text-end">
                                <button class="btn btn-sm btn-outline-danger">
                                    &times;
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-3 col-md-2">
                                <img src="{{ asset('images/makancontoh.jpg') }}" alt="product" class="img-fluid rounded"
                                    style="aspect-ratio:1/1; object-fit:cover;">
                            </div>
                            <div class="col-9 col-md-6">
                                <p class="fw-semibold mb-1">Product Name 2</p>
                                <p class="text-muted small mb-0">Kategori: Minuman</p>
                            </div>
                            <div class="col-6 col-md-2 text-center">
                                <div class="input-group input-group-sm justify-content-center">
                                    <button class="btn btn-outline-secondary" type="button">-</button>
                                    <input type="text" class="form-control text-center" value="2" style="max-width:40px">
                                    <button class="btn btn-outline-secondary" type="button">+</button>
                                </div>
                            </div>
                            <div class="col-4 col-md-1 text-end">
                                <p class="fw-semibold mb-0">Rp 45rb</p>
                            </div>
                            <div class="col-2 col-md-1 text-end">
                                <button class="btn btn-sm btn-outline-danger">
                                    &times;
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ url('/') }}" class="btn btn-outline-dark btn-sm">
                    &larr; Lanjut Belanja
                </a>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Ringkasan Pesanan</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal (3 item)</span>
                            <span>Rp 180.000</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Ongkos Kirim</span>
                            <span class="text-success">Gratis</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold mb-3">
                            <span>Total</span>
                            <span>Rp 180.000</span>
                        </div>
                        <div class="d-grid">
                            <a href="#" class="btn btn-warning fw-semibold">Bayar Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection