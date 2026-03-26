<section class="hero-wrapper mb-5 shadow-lg">
    <div id="heroCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-interval="6000">
        <div class="carousel-inner h-100">
            @foreach($heroData as $index => $hero)
                <div class="carousel-item h-100 {{ $index === 0 ? 'active' : '' }}">
                    <div class="hero-bg" style="background-image: url('{{ asset('images/' . ($index + 1) . '.jpg') }}');"></div>
                    <div class="hero-gradient"></div>

                    <div class="container position-relative h-100 d-flex align-items-center justify-content-center flex-column" style="z-index: 2; padding-top: 180px; padding-bottom: 160px; min-height: 95vh;">
                        <div class="row w-100 align-items-center">
                            <div class="col-lg-9 mx-auto text-center" data-aos="zoom-y-out">
                                <h1 class="display-3 fw-bolder text-white mb-4 lh-base" style="text-shadow: 0 4px 20px rgba(0,0,0,0.3);">
                                    {{ $hero['title'] }}
                                </h1>
                                <p class="lead text-white-50 mb-5 px-xl-5 fw-normal fs-4 lh-lg">
                                    {{ $hero['desc'] }}
                                </p>
                                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                                    <a href="#features" class="btn btn-premium btn-lg px-5 py-3 rounded-pill fs-6 shadow-lg">
                                        Jelajahi Solusi <i class="bi bi-arrow-right ms-2"></i>
                                    </a>
                                    <a href="#specs" class="btn btn-glass btn-lg px-5 py-3 rounded-pill fs-6">
                                        <i class="bi bi-play-circle me-2"></i> Lihat Spesifikasi
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="position-absolute bottom-0 start-0 end-0 pb-5 pt-3 mt-4" style="z-index: 10;">
            <div class="d-flex justify-content-center gap-4 align-items-center" data-aos="fade-up" data-aos-delay="200">
                <button class="btn btn-outline-light rounded-circle" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" style="width: 45px; height: 45px;">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <div class="carousel-indicators position-relative m-0 align-items-center gap-2">
                    @foreach($heroData as $index => $hero)
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}" style="width: 12px; height: 12px; border-radius: 50%; opacity: 0.5; border: none;"></button>
                    @endforeach
                </div>
                <button class="btn btn-outline-light rounded-circle" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" style="width: 45px; height: 45px;">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>
