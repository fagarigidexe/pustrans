<header id="header" class="header-compact">
    <nav class="navbar navbar-default topbar">
        <div class="container topbar-inner"><a href="{{ route('login') }}" class="topbar-login">LOGIN</a></div>
        <div class="container">
            <div class="header-options">
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="navbar-header ">
            <a href="{{ route('home') }}" class="navbar-brand">
                <img src="{{ asset('img/Logo_Unand.png') }}" alt="Logo UNAND">

                <img src="{{ asset('img/pustrans_andalas.png') }}" alt="Universitas Andalas" class="img-responsive">

                <span>
                    Pusat Studi Transportasi<br>Universitas Andalas
                </span>
            </a>

            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar"
                aria-expanded="false" aria-controls="navbar">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
        </div>
        <!-- Bagian PROFIL -->

        <nav id="navbar" class="navbar navbar-collapse collapse">
            <ul id="menu-menu-utama" class="nav navbar-nav">
                <li id="menu-item-1717"
                    class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-1717 dropdown">
                    <a title="PROFIL" href="#" data-toggle="dropdown" class="dropdown-toggle" aria-haspopup="true"
                        aria-expanded="false" aria-controls="navbar">PROFIL <span class="caret"></span></a>
                    <ul role="menu" class=" dropdown-menu ">
                        <li id="menu-item-964"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-964"><a
                                title="TENTANG PUSTRANS" href="{{ route('profil.tentang') }}">TENTANG PUSTRANS</a></li>
                        <li id="menu-item-4861"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-4861"><a
                                title="Struktur Organisasi" href="{{ route('profil.struktur') }}">Struktur
                                Organisasi</a></li>
                        <li id="menu-item-1716"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1716"><a
                                title="VISI DAN MISI" href="{{ route('profil.visi') }}">VISI DAN MISI</a>
                        </li>
                        <li id="menu-item-1721"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1721"><a
                                title="BIDANG KEAHLIAN" href="{{ route('profil.bidang') }}">BIDANG KEAHLIAN</a></li>

                        <li id="menu-item-959"
                            class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-959 dropdown">
                            <a title="SDM" href="#">SDM</a>
                            <ul role="menu" class=" dropdown-menu ">
                                <li id="menu-item-963"
                                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-963">
                                    <a title="Pimpinan &amp; Staff" href="{{ route('profil.sdm.pimpinan') }}">Pimpinan
                                        &amp; Staff</a>
                                </li>
                                <li id="menu-item-966"
                                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-966">
                                    <a title="Tim Ahli &amp; Peneliti" href="{{ route('profil.sdm.tim') }}">Tim Ahli
                                        &amp; Peneliti</a>
                                </li>
                            </ul>
                        </li>
                        <li id="menu-item-4994"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-4994"><a
                                title="MITRA" href="{{ route('profil.mitra') }}">MITRA</a>
                        </li>
                    </ul>
                </li>

                <!-- Kegiatan -->
                <li id="menu-item-960"
                    class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-960 dropdown">
                    <a title="KEGIATAN" href="#" data-toggle="dropdown" class="dropdown-toggle"
                        aria-haspopup="true" aria-expanded="false" aria-controls="navbar">KEGIATAN <span
                            class="caret"></span></a>
                    <ul role="menu" class=" dropdown-menu ">
                        <li id="menu-item-962"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-962"><a
                                title="PENELITIAN" href="{{ route('kegiatan.penelitian') }}">PENELITIAN</a></li>
                        <li id="menu-item-968"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-968"><a
                                title="Survei" href="{{ route('kegiatan.survei') }}">Survei</a></li>
                        <li id="menu-item-958"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-958"><a
                                title="Seminar" href="{{ route('kegiatan.seminar') }}">Seminar</a></li>
                        <li id="menu-item-2093"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2093"><a
                                title="NARASUMBER" href="{{ route('kegiatan.narasumber') }}">NARASUMBER</a></li>
                    </ul>
                </li>

                <!-- PELATIHAN -->
                <li id="menu-item-5044"
                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children menu-item-5044 dropdown">
                    <a title="Pelatihan" href="#" data-toggle="dropdown" class="dropdown-toggle"
                        aria-haspopup="true" aria-expanded="false" aria-controls="navbar">Pelatihan <span
                            class=" caret"></span></a>
                    <ul role="menu" class=" dropdown-menu ">
                        <li id="menu-item-961"
                            class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-961 dropdown">
                            <a title="PROGRAM PELATIHAN" href="#">PROGRAM PELATIHAN</a>
                            <ul role="menu" class=" dropdown-menu ">
                                <li id="menu-item-1508"
                                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1508">
                                    <a title="Perencanaan dan Pemodelan Transportasi"
                                        href="{{ route('pelatihan.program.pp1') }}">Perencanaan dan Pemodelan
                                        Transportasi</a>
                                </li>
                                <li id="menu-item-1517"
                                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1517">
                                    <a title="Dasar-Dasar Angkutan Barang"
                                        href="{{ route('pelatihan.program.pp2') }}">Dasar-Dasar Angkutan Barang</a>
                                </li>
                                <li id="menu-item-1516"
                                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1516">
                                    <a title="Managing Distribution"
                                        href="{{ route('pelatihan.program.pp3') }}">Managing Distribution</a>
                                </li>
                            </ul>
                        </li>
                        <li id="menu-item-5036"
                            class="menu-item menu-item-type-custom menu-item-object-custom menu-item-5036"><a
                                title="PENDAFTARAN PELATIHAN"
                                href="https://docs.google.com/forms/d/1OgnBWGb0N">PENDAFTARAN PELATIHAN</a></li>
                        <li id="menu-item-5217"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-5217"><a
                                title="JADWAL PELATIHAN" href="{{ route('pelatihan.jadwal') }}">JADWAL PELATIHAN</a>
                        </li>
                    </ul>
                </li>

                <!-- PUBLIKASI -->
                <li id="menu-item-2070"
                    class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-2070 dropdown">
                    <a title="PUBLIKASI" href="#" data-toggle="dropdown" class="dropdown-toggle"
                        aria-haspopup="true" aria-expanded="false" aria-controls="navbar">PUBLIKASI <span
                            class="caret"></span></a>
                    <ul role="menu" class=" dropdown-menu ">
                        <li id="menu-item-2083"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2083"><a
                                title="JURNAL" href="{{ route('publikasi.jurnal') }}">JURNAL</a></li>
                        <li id="menu-item-2131"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2131"><a
                                title="Conference" href="{{ route('publikasi.conference') }}">Conference</a></li>
                        <li id="menu-item-1725"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1725"><a
                                title="BUKU KARYA" href="{{ route('publikasi.buku') }}">BUKU KARYA</a></li>
                        <li id="menu-item-2085"
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2085"><a
                                title="Artikel Populer" href="{{ route('publikasi.artikel') }}">Artikel Populer</a>
                        </li>
                    </ul>
                </li>
                <li id="menu-item-4856"
                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-4856">
                    <a title="arsip" href="{{ route('arsip') }}">Arsip</a>
                </li>

                @if (session('is_login'))
                    <li class="menu-item menu-item-has-children dropdown"
                        style="margin-left: 20px; border-left: 1px solid #ddd; padding-left: 20px;">
                        <a title="ADMIN" href="{{ route('dashboard') }}" data-toggle="dropdown"
                            class="dropdown-toggle" aria-haspopup="true" aria-expanded="false">
                            <i class="bi bi-gear"></i> ADMIN <span class="caret"></span>
                        </a>
                        <ul role="menu" class="dropdown-menu">
                            <li><a href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                            </li>
                            <li><a href="{{ route('admin.berita.index') }}"><i class="bi bi-newspaper"></i> Kelola
                                    Berita</a></li>
                            <li><a href="{{ route('admin.artikel.index') }}"><i class="bi bi-file-earmark-text"></i>
                                    Kelola
                                    Artikel</a></li>
                            <li class="divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit"
                                        style="background: none; border: none; color: #333; cursor: pointer; padding: 10px 20px; width: 100%; text-align: left;">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endif
            </ul>
        </nav>
    </div>

</header>
