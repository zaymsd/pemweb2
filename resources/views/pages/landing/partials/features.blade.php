<div class="container" id="features">
    <div class="section-header" data-aos="fade-up">
        <span class="section-subtitle"><i class="bi bi-stars me-2"></i> Fitur Unggulan</span>
        <h2 class="display-5">Teknologi Cerdas</h2>
        <p class="text-muted fs-5 mt-3 mx-auto" style="max-width: 650px;">Pemantauan real-time yang memberikan Anda kendali penuh atas produksi dan masa depan energi Anda secara berkelanjutan.</p>
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-4 mt-4">
        @foreach($features as $feature)
            <div class="col" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                <div class="glass-card h-100 p-5 text-center">
                    <div class="icon-circle shadow-sm">
                        <i class="bi {{ $feature['icon'] }}"></i>
                    </div>
                    <h4 class="fw-bold mb-3">{{ $feature['title'] }}</h4>
                    <p class="text-muted mb-0 lh-lg" style="font-size: 0.95rem;">Sistem otomatis mencatat, menganalisis, dan melaporkan seluruh aktivitas komponen secara langsung ke genggaman Anda.</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
