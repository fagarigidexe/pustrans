<style>
    /* statistik section */
    .stat-wrapper {
        background: #fff;
    }

    .stat-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        justify-content: center;
    }

    .stat-card {
        flex: 1 1 40%;
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
    }

    .stat-number {
        font-size: 2rem;
        color: #ff6600;
        margin: 0;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #555;
    }
</style>

<section class="py-5 statistik-section">
    <div class="container">
        <div class="row g-4 justify-content-center">

            {{-- STATISTIK --}}
            <div class="col-md-6">
                <div class="stat-wrapper p-4 shadow rounded h-100 text-center">

                    <h4 class="stat-title">
                        Statistik Pengunjung
                    </h4>

                    <div class="stat-grid mt-4">
                        <div class="stat-card text-center" style="flex: 1 1 100%;">
                            <a href="#" id="stat-link">
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSstaXKFXMG5xTS487jHU2K7X4Fdm4Ups22OA&s"
                                    alt="Statistik
                                    Pengunjung"
                                    style="max-width:100%; height:200px; object-fit:contain;">
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            {{-- KEEP IN TOUCH --}}
            <div class="col-md-6">
                <div class="stat-wrapper p-4 shadow rounded h-100 text-center">

                    <h4 class="stat-title">
                        KEEP IN TOUCH
                    </h4>

                    <div class="d-flex justify-content-center mt-4 gap-4">

                        <a href="https://www.instagram.com/pustrans.unand/" target="_blank">
                            <i class="bi bi-instagram sosmed-icon instagram"></i>
                        </a>

                        <a href="https://www.facebook.com/profile.php?id=100065508850737" target="_blank">
                            <i class="bi bi-facebook sosmed-icon facebook"></i>
                        </a>

                        <a href="https://x.com/pustranss" target="_blank">
                            <i class="bi bi-twitter sosmed-icon twitter"></i>
                        </a>

                        <a href="https://www.youtube.com/@yourchannel" target="_blank">
                            <i class="bi bi-youtube sosmed-icon youtube"></i>
                        </a>

                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
