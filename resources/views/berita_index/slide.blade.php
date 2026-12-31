<style>
    /* =========================================================
                                                                                                                   BAGIAN SLIDER + BERITA
                                                                                                                ========================================================= */

    .custom-slide {
        display: flex;
        align-items: stretch;
        height: 380px;
        overflow: hidden;
        background: #ccbae7;
        border: 1px solid #eee;
    }

    .slide-text {
        flex: 1 1 40%;
        padding: 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .slide-text h2 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .slide-text p {
        font-size: 14px;
        color: #555;
        margin-bottom: 15px;
        line-height: 1.6;
    }

    .slide-media {
        flex: 1 1 60%;
    }

    .slide-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-left: 1px solid #eee;
    }

    .slide-text a {
        display: inline-block;
        padding: 8px 14px;
        background: var(--biru-tua);
        color: #fff;
        text-decoration: none;
        font-size: 13px;
    }

    .slide-text a:hover {
        background: var(--biru-gelap);
    }

    .swiper {
        width: 100%;
    }

    .swiper-wrapper {
        align-items: stretch;
    }

    .swiper-slide {
        display: flex;
    }

    .custom-slide {
        width: 100%;
    }

    /* ===== BERITA ===== */

    .news-img {
        width: 100%;
        max-width: 350px;
        max-height: 225px;
        object-fit: cover;
        border: 1px solid #eee;
        margin-top: 35px;
    }

    .row.text-center {
        display: flex !important;
        justify-content: center;
        flex-wrap: nowrap;
    }

    .row.text-center .col-md-4 {
        width: 33.333% !important;
        max-width: 33.333% !important;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .news-text-wrapper {
        width: 100%;
        max-width: 350px;
        text-align: left;
    }

    .date-berita {
        font-size: 12px;
        color: #6c757d;
        margin-bottom: 8px;
    }

    .news-text-link {
        text-decoration: none;
        color: #333;
        font-size: 15px;
        font-weight: 500;
    }

    .news-text-link:hover {
        color: #ff6600;
    }

    @media(max-width:768px) {

        .custom-slide {
            flex-direction: column;
            height: auto;
        }

        .row.text-center {
            flex-wrap: wrap !important;
        }

        .row.text-center .col-md-4 {
            width: 100% !important;
            max-width: 100% !important;
        }
    }
</style>

<main>

    <!-- ===== SLIDER ===== -->
    <section class="py-5 bg-light" style="margin-top:50px;">
        <div class="container">

            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
@if (!empty($slider) && count($slider) > 0)
@foreach ($slider as $slide)
                        <div class="swiper-slide">
                            <div class="custom-slide">

                                <div class="slide-text">
                                    <h2>{{ $slide->judul }}</h2>
                                    <p>{{ $slide->isi }}</p>

                                    <a target="blank" href="{{ $slide->link ?? '#' }}">BACA
                                        SELENGKAPNYA →</a>
                                </div>

                                <div class="slide-media">
                                    @php $slideImg = $slide->gambar ?? ($loop->index % 2 === 0 ? '1772046295.jpg' : '1772049297.jpg'); @endphp<img src="{{ asset('upload/' . $slideImg) }}" alt="{{ $slide->judul }}" loading="lazy">
                                </div>

                            </div>
                        </div>
                    @endforeach
@endif
</div>

                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-pagination"></div>

            </div>
        </div>
    </section>


    <!-- ===== BERITA ===== -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center">

                @foreach ($berita as $b)
                    <div class="col-md-4 mb-4 d-flex flex-column align-items-center">

                        <img src="{{ asset('upload/' . $b->gambar) }}" class="news-img">

                        <p class="text-muted mt-2 date-berita">
                            {{ date('d F Y', strtotime($b->tanggal)) }}
                        </p>

                        <div class="news-text-wrapper">
                            <a target="blank" href="{{ $b->link ?? '#' }}" class="news-text-link">
                                {{ $b->judul }}
                            </a>
                        </div>

                    </div>
                @endforeach

            </div>
        </div>
    </section>
    <br>
</main>


<!-- SWIPER -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        new Swiper(".mySwiper", {
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false
            },
            speed: 800,
            slidesPerView: 1,
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            }
        });

    });
</script>
