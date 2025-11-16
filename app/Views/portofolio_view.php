<div class="container my-5 py-5">
    <div class="text-center">
        <h2 class="section-title">Portofolio & Sertifikat</h2>
    </div>

    <section id="portofolio" class="py-5">

        <div class="row row-cols-1 row-cols-md-3 g-4 mt-4 justify-content-center">
            
            <?php foreach ($portofolio as $port) : ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="<?= base_url('img/' . esc($port['gambar_karya'])) ?>" class="card-img-top" alt="<?= esc($port['judul_karya']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($port['judul_karya']) ?></h5>
                        
                        <p class="card-text mt-2"><?= esc($port['deskripsi_karya']) ?></p>
                    </div>
                    
                    <?php if ($port['link_karya'] && $port['link_karya'] != '#') : ?>
                    <div class="card-footer" style="background-color: var(--color-card); border-top: 1px solid #333;">
                        <a href="<?= esc($port['link_karya']) ?>" class="btn btn-primary btn-sm" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-link-45deg"></i> Lihat Karya / Validasi
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
        <div class="text-center mt-5">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-primary"><i class="bi bi-arrow-left-short"></i> Kembali ke Home</a>
        </div>
    </section>
</div>