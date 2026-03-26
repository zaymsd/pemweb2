<footer class="pt-5 pb-4 mt-auto position-relative overflow-hidden" style="background-color: var(--solar-dark);">
    <!-- Decorative glow -->
    <div class="position-absolute top-0 start-50 translate-middle-x" style="width: 100%; height: 2px; background: linear-gradient(90deg, transparent, var(--solar-primary), transparent); opacity: 0.5;"></div>
    <div class="position-absolute top-0 start-50 translate-middle" style="width: 300px; height: 300px; background: var(--solar-primary); filter: blur(150px); opacity: 0.15; border-radius: 50%;"></div>

    <div class="container position-relative z-2">
        <div class="row gy-5 mb-5 mt-3">
            <div class="col-12 col-lg-5 text-center text-lg-start pe-lg-5">
                <a class="text-white text-decoration-none fw-bold fs-3 d-flex align-items-center justify-content-center justify-content-lg-start gap-2 mb-4" href="/">
                    <i class="bi bi-sun-fill text-warning"></i> SolarSync
                </a>
                <p class="text-white-50 lh-lg mb-4" style="font-size: 0.95rem;">
                    Solusi manajemen PLTS cerdas. Pantau tegangan, optimalkan baterai, dan wujudkan kemandirian energi berkelanjutan untuk masa depan yang lebih hijau.
                </p>
                <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                    <a href="#" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
            
            <div class="col-12 col-sm-6 col-lg-3 text-center text-sm-start mt-lg-0">
                <h6 class="text-uppercase fw-bold text-white mb-4 tracking-wider">Perusahaan</h6>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                    <li><a href="#" class="text-white-50 text-decoration-none hover-white transition-hover">Tentang Kami</a></li>
                    <li><a href="#specs" class="text-white-50 text-decoration-none hover-white transition-hover">Spesifikasi</a></li>
                    <li><a href="#features" class="text-white-50 text-decoration-none hover-white transition-hover">Fitur Unggulan</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none hover-white transition-hover">Karir</a></li>
                </ul>
            </div>

            <div class="col-12 col-sm-6 col-lg-4 text-center text-sm-start mt-lg-0">
                <h6 class="text-uppercase fw-bold text-white mb-4 tracking-wider">Hubungi Kami</h6>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                    <li class="d-flex align-items-start justify-content-center justify-content-sm-start gap-3">
                        <i class="bi bi-geo-alt-fill" style="color: var(--solar-primary);"></i>
                        <span class="text-white-50">Menara Energi, Kav. 45<br>Jakarta Selatan, 12950</span>
                    </li>
                    <li class="d-flex align-items-center justify-content-center justify-content-sm-start gap-3">
                        <i class="bi bi-envelope-fill" style="color: var(--solar-primary);"></i>
                        <a href="mailto:hello@solarsync.id" class="text-white-50 text-decoration-none hover-white">hello@solarsync.id</a>
                    </li>
                    <li class="d-flex align-items-center justify-content-center justify-content-sm-start gap-3">
                        <i class="bi bi-telephone-fill" style="color: var(--solar-primary);"></i>
                        <a href="tel:+6281234567890" class="text-white-50 text-decoration-none hover-white">+62 812-3456-7890</a>
                    </li>
                </ul>
            </div>
        </div>
        
        <hr class="border-white opacity-10 mb-4">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <p class="mb-0 text-white-50 small">
                &copy; {{ date('Y') }} SolarSync. Hak Cipta Dilindungi.
            </p>
            <div class="d-flex gap-4 small">
                <a href="#" class="text-white-50 text-decoration-none hover-white">Kebijakan Privasi</a>
                <a href="#" class="text-white-50 text-decoration-none hover-white">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
    
    <style>
        .hover-white { transition: color 0.3s ease; }
        .hover-white:hover { color: #fff !important; }
        .tracking-wider { letter-spacing: 1.5px; }
    </style>
</footer>
