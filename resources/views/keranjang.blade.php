@extends('layout.app')
@section('content')

    <div class="container py-5">
        <h4 class="fw-bold mb-3">Keranjangku</h4>
        <div class="border rounded p-4 text-center">
            <p class="text-muted mb-0">Keranjang kamu kosong</p>
            <a href="{{ url('/') }}" class="btn btn-outline-dark mt-3">Cari Produk</a>
        </div>
        <div class="border rounded overflow-hidden">
            <div class="card row g-4">
                <img src="{{ asset('images/makancontoh.jpg') }}" alt="product" class="img-fluid w-50">
                <div class="card-body">
                    <p class="mb-0 fw-semibold">Product Name</p>
                    <p class="text-muted mb-2">Rp 90.000.000</p>
                    <a href="{{ url('/keranjang') }}" class="btn btn-outline-secondary btn-sm w-50">Add to Cart</a>
                </div>
            </div>
        </div>
        <div>

        </div>
@endsection