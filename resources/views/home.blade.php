@extends('layouts.frontend')

@section('content')

    <!-- hero-section area start here -->
    <div id="carouselExampleDark" class="carousel carousel-dark slide">
        <div class="carousel-indicators">
            @foreach ($sliders as $slider)
                <button type="button"
                    data-bs-target="#carouselExampleDark"
                    data-bs-slide-to="{{ $loop->index }}"
                    class="{{ $loop->first ? 'active' : '' }}"
                    aria-current="{{ $loop->first ? 'true' : 'false' }}"
                    aria-label="Slide {{ $loop->iteration }}">
                </button>
            @endforeach
        </div>

        <div class="carousel-inner">
            @foreach ($sliders as $slider)
                <div class="carousel-item {{ $loop->first ? 'active' : '' }}" data-bs-interval="10000">
                    <img src="{{ Storage::url($slider->image_url) }}" class="d-block w-100" alt="{{ $slider->title }}">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>{{ $slider->title }}</h5>
                        <p>{{ $slider->subtitle }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Previous</span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>


    <!-- hero-section area end here -->

    <!-- Popular Categories area start here -->
    <div class="popular-categories-area section-bg section-top pb-100">
        <div class="container">
            <div class="section-header-area">
                <div class="row">
                    <div class="col-md-6">
                        <h3 class="sub-title">Popular Collections</h3>
                        <h2 class="section-title">Popular Categories</h2>
                    </div>
                    <div class="col-md-6 align-self-end text-md-end">
                        <a href="{{ route('products.all') }}" class="primary-btn">View All Products</a>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach($categories as $category)
                    <div class="col-lg-4 col-md-6">
                        <a class="single-categorie" href="{{ route('products.category', $category->id) }}">
                            <div class="categorie-wrap">
                                <div class="categorie-icon">
                                    <i class="icon {{ $category->icon_class }}"></i>
                                </div>
                                <div class="categorie-info">
                                    <h3 class="categorie-name">{{ $category->name }}</h3>
                                    <h4 class="categorie-subtitle">{{ $category->subtitle }}</h4>
                                </div>
                            </div>
                            <i class="arrow flaticon-right-arrow"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Popular Categories area end here -->

@endsection









{{-- @section('content')
<div class="container py-4">
    <h2 class="mb-4">Latest Products</h2>

    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-3 mb-4">
                <div class="card">
                    <a href="">
                        @if($product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->image) }}" class="card-img-top" alt="{{ $product->name }}">
                        @endif
                    </a>
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        @if ($product->discount_price)
                            <p class="text-danger mb-0">৳{{ $product->discount_price }}</p>
                            <p class="text-muted"><del>৳{{ $product->price }}</del></p>
                        @else
                            <p class="mb-0">৳{{ $product->price }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection --}}
