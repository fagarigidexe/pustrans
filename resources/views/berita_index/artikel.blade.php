<style>
    /*================================ BAGIAN ARTIKEL ============================================================================================*/

    /* Judul section */
    .section-title {
        display: inline-block;
        position: relative;
        font-weight: bold;
        margin-bottom: 25px;
    }

    .section-title::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -6px;
        width: 100%;
        height: 3px;
        background-color: #87cefa;
    }

    .article-box {
        text-align: center;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.08);
        height: 100%;
        display: flex;
        flex-direction: column;
        border-radius: 0 !important;
    }

    .article-box img {
        border-radius: 0 !important;
        width: 100%;
        height: 230px;
        object-fit: cover;
        display: block;
    }

    .article-box a.selengkapnya-link {
        display: inline-block;
        color: #000;
        font-weight: 500;
        text-decoration: none;
        margin: 10px 0 4px;
        transition: color 0.3s ease;
    }

    .article-box a.selengkapnya-link:hover {
        color: #ff6600;
    }

    .article-box p {
        font-size: 1rem;
        margin: 0 15px 15px;
    }

    .article-box .text-muted {
        font-size: 0.8rem;
    }

    .view-all-link {
        font-weight: bold;
        font-size: 0.9rem;
        color: #ff6600;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .view-all-link:hover {
        color: #d94f00;
    }

    .view-all-wrapper {
        margin-top: 20px;
        text-align: right;
    }

    ! ! ! ! ! ! ! ! ! HARUS SAMA TITIK.
</style>

<main>
    <section class="py-5 bg-white">

        <div class="container">

            {{-- Judul --}}
            <h3 class="mb-4 section-title">ARTIKEL</h3>

            <div class="row g-4">

                @isset($artikel)
                    @foreach ($artikel as $a)
                        <div class="col-md-4">
                            <div class="article-box">

                                <img src="{{ $a->gambar ? asset('upload/' . $a->gambar) : asset('img/default.png') }}"
                                    alt="{{ $a->judul }}">

                                <a href="{{ route('artikel.show', $a->id) }}" class="selengkapnya-link" target="_blank">
                                    {{ $a->judul }}
                                </a>

                                <p class="text-muted">
                                    {{ !empty($a->tanggal) ? \Carbon\Carbon::parse($a->tanggal)->translatedFormat('d F Y') : '-' }}
                                </p>

                                <p>
                                    {{ \Illuminate\Support\Str::limit((string) ($a->isi ?? ''), 120) }}
                                </p>

                            </div>
                        </div>
                    @endforeach
                @endisset
            </div>

            {{-- View All --}}
            <div class="view-all-wrapper">
                <a href="{{ route('artikel') }}" class="view-all-link">
                    VIEW ALL <span class="ms-1">&#x279C;</span>
                </a>
            </div>

        </div>
    </section>
</main>
