<div class="container my-5">

    <section id="home" class="py-5 text-center">
        <img src="<?= base_url('img/' . esc($profil['foto_profil'])) ?>" class="rounded-circle shadow-lg" width="200" height="200" alt="Foto Profil" style="object-fit: cover; border: 5px solid var(--color-accent);">
        <h1 class="display-4 mt-4" style="font-weight: 900;"><?= esc($profil['nama_lengkap']) ?></h1>
        <p class="lead" style="color: var(--color-text-secondary); font-size: 1.5rem;">
            Junior Web Developer | Scriptwriter
        </p>
        
        <div class="col-lg-8 mx-auto mt-4">
            <h4 class="section-title" style="margin-bottom: 2rem;">Tentang Saya</h4>
            <p class="text-secondary" style="font-size: 1.1rem; line-height: 1.7;">
                "<?= esc($profil['tentang_saya']) ?>"
            </p>
        </div>

        <div class="mt-4 contact-section">
            <div class="contact-buttons">
                <div class="social-links" id="social-links">
                    <a href="https://github.com/DaffaAlap26" class="social-btn" target="_blank" title="GitHub">
                        <i class="bi bi-github"></i>
                    </a>
                    <a href="#" class="social-btn" target="_blank" title="LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="mailto:<?= esc($profil['email']) ?>" class="social-btn" title="Email">
                        <i class="bi bi-envelope-fill"></i>
                    </a>
                    <a href="https://wa.me/6282246229871" class="social-btn" target="_blank" title="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>

                <button class="btn btn-primary btn-lg" id="contact-trigger">
                    <i class="bi bi-envelope-fill" id="contact-icon"></i> 
                    <span id="contact-text">Hubungi Saya</span>
                </button>
                
                <a href="<?= base_url('/portofolio') ?>" class="btn btn-outline-primary btn-lg">
                    Lihat Portofolio
                </a>
            </div>
        </div>
        
    </section>

    <hr class="my-5" style="border-color: #333;">

    <section id="pengalaman-ringkas" class="py-5">
        <div class="text-center">
            <h2 class="section-title">Pengalaman</h2>
        </div>
        <ul class="list-group list-group-flush col-lg-10 mx-auto mt-4">
            <?php foreach ($pengalaman as $exp) : ?>
            <li class="list-group-item mb-3 p-3 shadow-sm">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1" style="color: var(--color-accent);"><?= esc($exp['judul_posisi']) ?></h5>
                    <small class="text-secondary">
                        <?= date('M Y', strtotime($exp['tanggal_mulai'])) ?> - 
                        <?= $exp['tanggal_selesai'] ? date('M Y', strtotime($exp['tanggal_selesai'])) : 'Sekarang' ?>
                    </small>
                </div>
                <h6 class="mb-2" style="color: var(--color-text);"><?= esc($exp['nama_tempat']) ?> <span class="badge bg-secondary"><?= esc($exp['tipe']) ?></span></h6>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="text-center mt-4">
            <a href="<?= base_url('/pengalaman') ?>" class="btn btn-outline-primary">Lihat Detail Pengalaman & Deskripsi <i class="bi bi-arrow-right-short"></i></a>
        </div>
    </section>

    <hr class="my-5" style="border-color: #333;">

    <section id="pendidikan-ringkas" class="py-5">
        <div class="text-center">
            <h2 class="section-title">Pendidikan</h2>
        </div>
        <div class="row g-4 justify-content-center mt-4">
            <?php foreach ($pendidikan as $p) : ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm text-center">
                    <div class="card-body p-4">
                        <h5 class="card-title"><?= esc($p['nama_institusi']) ?></h5>
                        <h6 class="card-subtitle mb-2"><?= esc($p['jenjang']) ?> <?= esc($p['jurusan'] ? '- ' . $p['jurusan'] : '') ?></h6>
                        <?php if ($p['tahun_mulai']) : ?>
                        <p class="card-text text-secondary mt-3">
                            <i class="bi bi-calendar3"></i> 
                            <?= esc($p['tahun_mulai']) ?> 
                            <?php if ($p['tahun_selesai'] == NULL) : ?>
                                <span class="badge bg-secondary ms-1">Masih Studi</span>
                            <?php else : ?>
                                - <?= esc($p['tahun_selesai']) ?>
                            <?php endif; ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <hr class="my-5" style="border-color: #333;">

    <section id="keahlian-ringkas" class="py-5">
        <div class="text-center">
            <h2 class="section-title">Keahlian</h2>
        </div>
        <div class="row mt-4">
            <?php foreach ($keahlian as $k) : ?>
            <div class="col-md-6 mb-4">
                <p class="mb-2" style="font-weight: 700; font-size: 1.1rem;"><?= esc($k['nama_keahlian']) ?></p>
                <div class="progress" role="progressbar">
                    <div class="progress-bar" style="width: <?= esc($k['persentase_keahlian']) ?>%"><?= esc($k['persentase_keahlian']) ?>%</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <hr class="my-5" style="border-color: #333;">

    <section id="portofolio-ringkas" class="py-5">
        <div class="text-center">
            <h2 class="section-title">Portofolio</h2>
        </div>
        
        <div class="row row-cols-1 row-cols-md-3 g-4 mt-4 justify-content-center">
            
            <?php foreach ($portofolio as $port) : ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="<?= base_url('img/' . esc($port['gambar_karya'])) ?>" class="card-img-top" alt="<?= esc($port['judul_karya']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($port['judul_karya']) ?></h5>
                        </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= base_url('/portofolio') ?>" class="btn btn-outline-primary">Lihat Semua Portofolio & Detail <i class="bi bi-arrow-right-short"></i></a>
        </div>
    </section>
</div>