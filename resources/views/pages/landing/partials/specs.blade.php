<div class="container" id="specs">
    <div class="section-header" data-aos="fade-up">
        <span class="section-subtitle"><i class="bi bi-cpu me-2"></i> Performa Premium</span>
        <h2 class="display-5">Spesifikasi Sistem</h2>
        <p class="text-muted fs-5 mt-3 max-w-2xl mx-auto" style="max-width: 600px;">Dirancang dengan komponen kelas atas untuk memastikan efisiensi dan ketahanan maksimal dalam jangka panjang.</p>
    </div>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mt-2">
        @foreach($systemSpecs as $key => $value)
            <div class="col" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="glass-card h-100 p-4 p-xl-5 text-center d-flex flex-column justify-content-center">
                    <h6 class="text-muted fw-bold text-uppercase mb-3" style="font-size: 0.8rem; letter-spacing: 1.5px;">{{ $key }}</h6>
                    <p class="display-6 fw-bolder mb-0 text-gradient" style="font-size: 2.2rem;">{{ $value }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
