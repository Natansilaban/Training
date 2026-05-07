@extends('layout.app')
@section('content')

    <div class="container py-3">
        <div class="input-group">
            <input type="search" class="form-control" placeholder="Cari produk...">
            <button class="btn btn-warning" type="button">Cari</button>
        </div>
    </div>


    <div class="container mb-4">
        <div class="row g-4">

            <div class="col-12 col-md-5">
                <div class=" border-0 shadow-sm rounded overflow-hidden">
                    <img src="{{ asset('images/makancontoh.jpg') }}" class="img-fluid w-40" alt="product">
                </div>
            </div>


            <div class="col-12 col-md-7">
                <h4 class="fw-bold">Product Name</h4>
                <h5 class="text-muted mb-3">Rp 90.000.000</h5>

                <p class="fw-semibold mb-1">Deskripsi</p>
                <p class="text-muted">
                    makanan ini sangat enak ,mantap ,renyah , empuk ,nikmat dan dapat memuaskan diri anda (sudah di test
                    oleh Arthur Ellshadai)
                </p>

                <div class="d-flex align-items-center gap-3 mt-4">
                    <div class="input-group" style="width: 120px;">
                        <button class="btn btn-outline-secondary" type="button">-</button>
                        <input type="number" class="form-control text-center" value="1" min="1">
                        <button class="btn btn-outline-secondary" type="button">+</button>
                    </div>
                    <button class="btn btn-dark px-4">Add to Cart</button>
                </div>
            </div>
        </div>
    </div>


    <div class="container mb-4">
        <h5 class="mb-3">Barang Lain</h5>
        <div class="row g-3">

            <div class="col-6 col-md-3">
                <a href="#" class="text-decoration-none text-dark">
                    <div class="card rounded overflow-hidden">
                        <img src="{{ asset('images/makancontoh.jpg') }}" class="card-img-top" alt="product">
                        <div class="card-body text-center px-0">
                            <p class="mb-0 fw-semibold">Product Name</p>
                            <p class="text-muted mb-0">Rp 90.000.000</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="#" class="text-decoration-none text-dark">
                    <div class="card rounded overflow-hidden">
                        <img src="{{ asset('images/makancontoh.jpg') }}" class="card-img-top" alt="product">
                        <div class="card-body text-center px-0">
                            <p class="mb-0 fw-semibold">Product Name</p>
                            <p class="text-muted mb-0">Rp 90.000.000</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="#" class="text-decoration-none text-dark">
                    <div class="card rounded overflow-hidden">
                        <img src="{{ asset('images/makancontoh.jpg') }}" class="card-img-top" alt="product">
                        <div class="card-body text-center px-0">
                            <p class="mb-0 fw-semibold">Product Name</p>
                            <p class="text-muted mb-0">Rp 90.000.000</p>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>

@endsection