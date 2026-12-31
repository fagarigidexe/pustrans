<style>
    /*================================ BAGIAN WEBINAR ============================================*/

    .webinar-section {
        background-color: var(--biru-tua);
        background-image: url("/PTUA/assets/img/motif-bg.png");
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        padding: 60px 0 40px;
        color: #ffffff;
    }

    /* IMAGE */
    .webinar-img {
        width: 100%;
        height: 470px;
        object-fit: cover;
        border-radius: 10px;
        display: block;
    }

    /* TEXT */
    .webinar-text {
        color: #ffffff;
    }

    .banner-row .webinar-text {
        max-width: 100%;
        margin-left: 40px;
        margin-bottom: 0;
    }

    /* VIDEO */
    .video-card {
        border-radius: 10px;
        overflow: hidden;
        background: #000;
        padding: 10px;
        margin-left: 40px;
    }

    .video-card iframe {
        width: 100%;
        height: 100%;
        border: 0;
    }

    /* COLOR */
    .webinar-section h2,
    .webinar-section h4,
    .webinar-section p {
        color: #ffffff;
    }

    .webinar-section p {
        margin-bottom: 12px;
    }

    /* SPACING */
    .banner-row>[class^="col-"],
    .video-row>[class^="col-"] {
        padding-top: 10px;
        padding-bottom: 10px;
    }

    /* RESPONSIVE */
    @media (max-width: 991px) {

        .banner-row .webinar-text,
        .video-row .webinar-text {
            margin-left: 0;
            text-align: left !important;
        }

        .video-card {
            margin-left: 0;
        }

        .webinar-img {
            height: auto;
        }

        .banner-row,
        .video-row {
            margin-bottom: 25px;
        }
    }

    /* === Pustrans Vercel webinar clamp === */
    .webinar-section {
        position: relative;
        z-index: 1;
        overflow: hidden;
        background-color: var(--biru-tua, #0b2c5d);
        background-image: linear-gradient(135deg, #0b2c5d 0%, #13468f 100%) !important;
    }
    .webinar-section img {
        max-width: 100% !important;
        max-height: 420px !important;
        width: auto !important;
        height: auto !important;
        object-fit: contain !important;
    }
    .webinar-section .webinar-img {
        width: 100% !important;
        max-height: 420px !important;
        object-fit: contain !important;
    }
</style>


<main>
    <section class="py-5 webinar-section">
        <div class="container">

            {{-- ================= BANNER WEBINAR ================= --}}
            @php
                $activeWebinar = isset($webinar) && $webinar->count() ? $webinar->first() : null;
            @endphp
            <div class="row align-items-center banner-row mb-5 mt-5">

                <div class="col-md-5">
                    @if ($activeWebinar && $activeWebinar->gambar)
                        <img src="{{ asset('upload/' . $activeWebinar->gambar) }}" class="img-fluid webinar-img"
                            alt="Banner Webinar">
                    @else
                        <img src="{{ asset('img/transformasi.png') }}" class="img-fluid webinar-img"
                            alt="Banner Webinar">
                    @endif
                </div>

                <div class="col-md-7">
                    <div class="webinar-text">
                        <h2 class="fw-bold text-decoration-underline">
                            {{ $activeWebinar ? $activeWebinar->judul : 'Tidak ada webinar saat ini' }}
                        </h2>

                        @if ($activeWebinar)
                            <p class="mt-3">
                                {!! nl2br(e($activeWebinar->isi ?: '')) !!}
                            </p>

                            @if ($activeWebinar->link)
                                <a href="{{ $activeWebinar->link }}" class="btn btn-warning mt-3" target="_blank">
                                    Lihat Detail / Registrasi
                                </a>
                            @endif
                        @else
                            <p class="mt-3 text-muted">Webinar belum tersedia.</p>
                        @endif
                    </div>
                </div>

            </div>

            {{-- ================= VIDEO SECTION ================= --}}
            <div class="row align-items-center video-row">

                <div class="col-md-5">
                    <div class="webinar-text">
                        <h4 class="fw-bold text-decoration-underline">
                            Video PUSTRANS
                        </h4>

                        <p>
                            Cuplikan kegiatan terbaru dari Pusat Studi Transportasi
                            Universitas Andalas. Saksikan dokumentasi kami untuk
                            mengetahui lebih jauh tentang aktivitas dan kontribusi
                            dalam bidang transportasi.
                        </p>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="video-card shadow-sm">
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/ik8jfDQrLAs" title="Video PUSTRANS"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>
</main>
