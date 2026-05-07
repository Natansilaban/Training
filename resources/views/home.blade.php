@extends('layout.app')
@section('content')
    <div class="container py-3">
        <div class="input-group">
            <input type="search" class="form-control" placeholder="Cari produk...">
            <button class="btn btn-warning" type="button">Cari</button>
        </div>
    </div>
    <div class="container mb-4">
        <div class="border rounded p-5 text-center bg-warning">
            <h4 class="fw-bold">Banner</h4>
            <p class="text-muted mb-0">sepsial ni cuy</p>
        </div>
    </div>
    <div class="container mb-4">
        <h5 class="mb-3">Produk</h5>
        <div class="row g-3">

            <div class="col-6 col-md-3">
                <a href="{{ url('/cart') }}" class="text-decoration-none text-dark">
                    <div class="card rounded overflow-hidden col">
                        <img src="{{  asset('images/makancontoh.jpg') }}" class="card-img-top" alt="product">
                        <div class="card-body text-center px-0">
                            <p class="mb-0 fw-semibold">Product Name</p>
                            <p class="text-muted mb-2">Rp 90.000.000</p>
                            <a href="#" class="btn btn-outline-dark btn-sm w-50">Add to Cart</a>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ url('/cart') }}" class="text-decoration-none text-dark">
                    <div class="card rounded overflow-hidden col">
                        <img src="{{  asset('images/makancontoh.jpg') }}" class="card-img-top" alt="product">
                        <div class="card-body text-center px-0">
                            <p class="mb-0 fw-semibold">Product Name</p>
                            <p class="text-muted mb-2">Rp 90.000.000</p>
                            <a href="#" class="btn btn-outline-dark btn-sm w-50">Add to Cart</a>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ url('/cart') }}" class="text-decoration-none text-dark">
                    <div class="card rounded overflow-hidden col">
                        <img src="{{  asset('images/makancontoh.jpg') }}" class="card-img-top" alt="product">
                        <div class="card-body text-center px-0">
                            <p class="mb-0 fw-semibold">Product Name</p>
                            <p class="text-muted mb-2">Rp 90.000.000</p>
                            <a href="#" class="btn btn-outline-dark btn-sm w-50">Add to Cart</a>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ url('/cart') }}" class="text-decoration-none text-dark">
                    <div class="card rounded overflow-hidden col">
                        <img src="{{  asset('images/makancontoh.jpg') }}" class="card-img-top" alt="product">
                        <div class="card-body text-center px-0">
                            <p class="mb-0 fw-semibold">Product Name</p>
                            <p class="text-muted mb-2">Rp 90.000.000</p>
                            <a href="#" class="btn btn-outline-dark btn-sm w-50">Add to Cart</a>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
    <div class="container mb-5">
        <h5 class="mb-3">Categories</h5>
        <div class="row g-3">

            <div class="col-6 col-md-3">
                <div class="border rounded p-4 text-center">Category</div>
            </div>

            <div class="col-6 col-md-3">
                <div class="border rounded p-4 text-center">Category</div>
            </div>

            <div class="col-6 col-md-3">
                <div class="border rounded p-4 text-center">Category</div>
            </div>

            <div class="col-6 col-md-3">
                <div class="border rounded p-4 text-center">Category</div>
            </div>

        </div>
    </div>
@endsection