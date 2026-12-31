{{-- ======================= KABAR & AGENDA PUSTRANS ======================= --}}

<style>
    /* ===== CSS LANGSUNG DIGABUNG ===== */

    .kabar-agenda-section {
        background: #ad9b30ff;
        min-height: 400px;
        font-family: Arial, sans-serif;
    }

    .section-wrapper {
        padding-top: 50px;
    }

    .section-header {
        color: #1b2c47;
        font-size: 3rem;
        margin-bottom: 1.5rem;
    }

    .section-header::after {
        content: "";
        display: block;
        height: 4px;
        background: #1b2c47;
        margin-top: 5px;
        width: 100%;
    }

    .btn-link-custom {
        text-decoration: none;
        color: #1b2c47;
        font-size: 2rem;
        transition: .3s;
    }

    .btn-link-custom:hover {
        color: orange;
    }

    .agenda-desc {
        line-height: 1.4;
    }

    .agenda-box {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .date-box {
        min-width: 70px;
        text-align: center;
        margin-right: 1rem;
    }

    .agenda-date {
        font-size: 3.2rem;
        color: #1b2c47;
        line-height: 1;
    }

    .agenda-month {
        text-transform: uppercase;
        font-size: 1rem;
        color: #1b2c47;
    }
</style>


<section class="py-5 kabar-agenda-section">

    <div class="container section-wrapper">
        <div class="row">

            {{-- ===== KABAR ===== --}}
            <div class="col-md-6 mb-4">

                <div class="section-header">
                    <i class="bi bi-rss-fill"></i> Kabar Pustrans - Andalas
                </div>

                <a href="#" class="btn-link-custom d-block mt-3">
                    Kisah Dibangunnya Universitas Andalas
                </a>

                <small class="text-muted">
                    {{ \Carbon\Carbon::parse('2025-07-31')->translatedFormat('d F Y') }}
                </small>

            </div>


            {{-- ===== AGENDA ===== --}}
            <div class="col-md-6">

                <div class="section-header">
                    <i class="bi bi-pencil"></i> Agenda Pustrans
                </div>

                @if (isset($agenda) && $agenda->count())
                    <ul style="list-style:none;padding-left:0;margin-top:1rem;">
                        @foreach ($agenda as $item)
                            <li style="padding:10px 0;border-bottom:1px solid rgba(0,0,0,0.05);">
                                <a href="{{ $item->link ?: '#' }}" class="btn-link-custom"
                                    @if ($item->link) target="_blank" @endif>
                                    {{ $item->judul }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">Belum ada agenda terjadwal.</p>
                @endif

            </div>

        </div>
    </div>

</section>
