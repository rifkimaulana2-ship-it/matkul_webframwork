<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas UTS Web Framework - {{ $biodata->nama ?? 'Nama Elite' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
        }
        .cv-container {
            max-width: 1050px;
            margin: 40px auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); 
            background-color: white;
            border-radius: 5px;
        }
        .sidebar-left {
            background-color: #2c3e50; /* Abu-abu gelap/Navy */
            color: white;
            padding: 40px 30px;
            border-radius: 5px 0 0 5px;
        }
        .main-right {
            background-color: white;
            padding: 40px;
            border-radius: 0 5px 5px 0;
        }
        .header-name {
            font-family: 'Oswald', sans-serif;
            font-size: 3rem;
            color: #2c3e50;
            line-height: 1.1;
        }
        .header-title {
            font-size: 1.2rem;
            color: #f39c12; /* Aksen Kuning/Emas */
            font-weight: 500;
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .profile-img-container {
            width: 150px;
            height: 150px;
            overflow: hidden;
            border-radius: 50%;
            border: 5px solid #f39c12; /* Bingkai Kuning/Emas */
            margin-bottom: 25px;
        }
        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        /* Style untuk Heading di Kolom Kiri */
        .sidebar-section h5 {
            color: #f39c12; /* Warna Kuning/Emas */
            text-transform: uppercase;
            font-weight: 700;
            font-size: 1rem;
            margin-top: 25px;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        /* Style untuk Heading di Kolom Kanan */
        .section-title-right {
            font-family: 'Oswald', sans-serif;
            color: #2c3e50;
            text-transform: uppercase;
            font-weight: 700;
            font-size: 1.8rem;
            margin-top: 30px;
            margin-bottom: 15px;
            padding-left: 10px;
            border-left: 5px solid #f39c12; /* Garis blok aksen */
        }
        .timeline-date {
            color: #2c3e50;
            font-size: 0.9rem;
            font-weight: 700;
            background-color: #f3f3f3;
            padding: 5px 10px;
            display: inline-block;
            margin-bottom: 8px;
        }
        .experience-card {
            border: 1px solid #e0e0e0;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            transition: box-shadow 0.3s;
        }
        .experience-card:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
        .skill-tag {
            background-color: #34495e;
            color: white;
            padding: 5px 10px;
            margin-right: 5px;
            margin-bottom: 8px;
            display: inline-block;
            border-radius: 3px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="container cv-container">
    <div class="row g-0">

        <div class="col-md-4 sidebar-left">
            
            <div class="profile-img-container mx-auto">
                <img src="{{ asset('images/my_photo.jpeg') }}" alt="Foto Profil" class="profile-img">
            </div>

            <div class="sidebar-section">
                <h5><i class="fas fa-id-card me-2"></i>Informasi Kontak</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2"><i class="fas fa-envelope fa-fw me-2 text-warning"></i>{{ $biodata->email ?? 'email@contoh.com' }}</li>
                    <li class="mb-2"><i class="fas fa-phone fa-fw me-2 text-warning"></i>{{ $biodata->telepon ?? '0812...' }}</li>
                    <li class="mb-2"><i class="fas fa-map-marker-alt fa-fw me-2 text-warning"></i>{{ $biodata->alamat ?? 'Kota Anda' }}</li>
                </ul>
            </div>
            
            <div class="sidebar-section">
                <h5><i class="fas fa-code me-2"></i>Keahlian Teknis</h5>
                <div class="d-flex flex-wrap gap-2">
                    @forelse ($keahlian as $item)
                        <span class="skill-tag">{{ $item->nama_skill }} ({{ $item->tingkat }})</span>
                    @empty
                        <p class="text-muted small">Data keahlian belum tersedia.</p>
                    @endforelse
                </div>
            </div>
            
            <div class="sidebar-section">
                <h5><i class="fas fa-language me-2"></i>Bahasa</h5>
                <ul class="list-unstyled small">
                    <li class="mb-1"><span class="text-warning me-2">●</span> Indonesia (Native)</li>
                    <li class="mb-1"><span class="text-warning me-2">●</span> Inggris (Intermediate)</li>
                </ul>
            </div>

        </div>

        <div class="col-md-8 main-right">
            
            <h1 class="header-name">{{ $biodata->nama ?? 'NAMA LENGKAP ELITE' }}</h1>
            <p class="header-title">{{ $biodata->deskripsi_singkat ?? 'PROFESI UTAMA' }}</p>

            <h4 class="section-title-right"><i class="fas fa-bullseye me-2"></i>Ringkasan Profesional</h4>
            <p class="text-secondary mb-4">
                {{ $biodata->deskripsi_singkat ?? 'Gunakan paragraf ini untuk memberikan rangkuman singkat dan kuat mengenai keahlian inti, pencapaian terbesar, dan ambisi karir Anda.' }}
            </p>

            <h4 class="section-title-right"><i class="fas fa-graduation-cap me-2"></i>Riwayat Pendidikan</h4>
            @forelse ($pendidikan as $item)
                <div class="experience-card">
                    <p class="timeline-date">{{ $item->tahun_masuk }} — {{ $item->tahun_lulus }}</p>
                    <h5 class="fw-bold mb-0 text-primary">{{ $item->gelar }} - {{ $item->jurusan }}</h5>
                    <p class="small text-muted mb-0">{{ $item->nama_institusi }}</p>
                </div>
            @empty
                <p class="text-secondary small">Data riwayat pendidikan belum tersedia.</p>
            @endforelse

            <h4 class="section-title-right"><i class="fas fa-chart-line me-2"></i>Pengalaman Profesional</h4>
            @forelse ($pengalaman as $item)
                <div class="experience-card">
                    <p class="timeline-date">{{ $item->tahun_mulai }} — {{ $item->tahun_selesai }}</p>
                    <h5 class="fw-bold mb-0 text-dark">{{ $item->judul }}</h5>
                    <p class="small text-muted mb-2 fst-italic">{{ $item->nama_institusi ?? ucfirst($item->jenis) }}</p>
                    <p class="small text-dark">{{ $item->deskripsi }}</p>
                </div>
            @empty
                <p class="text-secondary small">Data riwayat pengalaman belum tersedia.</p>
            @endforelse

            <h4 class="section-title-right"><i class="fas fa-layer-group me-2"></i>Proyek & Portofolio</h4>
            <div class="row g-3">
                @forelse ($portofolio as $item)
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="card-title fw-bold text-dark">{{ $item->judul_karya }}</h6>
                                <p class="card-text small text-secondary">{{ Str::limit($item->deskripsi, 70) }}</p>
                                @if($item->link_proyek)
                                    <a href="{{ $item->link_proyek }}" target="_blank" class="btn btn-sm btn-warning mt-2 text-dark">
                                        Lihat Proyek <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><p class="text-secondary small">Data portofolio belum tersedia.</p></div>
                @endforelse
            </div>

        </div>
        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>