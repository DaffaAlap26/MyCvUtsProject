<div class="container my-5 py-5">
    <div class="text-center">
        <h2 class="section-title">Riwayat Pendidikan</h2>
    </div>

    <section id="pendidikan" class="py-5">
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
        <div class="text-center mt-5">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-primary"><i class="bi bi-arrow-left-short"></i> Kembali ke Home</a>
        </div>
    </section>
</div>