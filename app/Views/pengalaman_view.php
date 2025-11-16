<div class="container my-5 py-5">
    <div class="text-center">
        <h2 class="section-title">Detail Pengalaman</h2>
    </div>

    <section id="pengalaman" class="py-5">
        <ul class="list-group list-group-flush col-lg-10 mx-auto mt-4">
            <?php foreach ($pengalaman as $exp) : ?>
            <li class="list-group-item mb-3 p-4 shadow-sm">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1" style="color: var(--color-accent);"><?= esc($exp['judul_posisi']) ?></h5>
                    <small class="text-secondary">
                        <?= date('M Y', strtotime($exp['tanggal_mulai'])) ?> - 
                        <?= $exp['tanggal_selesai'] ? date('M Y', strtotime($exp['tanggal_selesai'])) : 'Sekarang' ?>
                    </small>
                </div>
                <h6 class="mb-2" style="color: var(--color-text);"><?= esc($exp['nama_tempat']) ?> <span class="badge bg-secondary"><?= esc($exp['tipe']) ?></span></h6>
                
                <p class="card-text mt-3"><?= nl2br(esc($exp['deskripsi'])) ?></p>
            </li>
            <?php endforeach; ?>
        </ul>
        <div class="text-center mt-5">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-primary"><i class="bi bi-arrow-left-short"></i> Kembali ke Home</a>
        </div>
    </section>
</div>