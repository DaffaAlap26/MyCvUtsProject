<div class="container my-5 py-5">
    <div class="text-center">
        <h2 class="section-title">Keahlian (Detail)</h2>
    </div>

    <section id="keahlian" class="py-5">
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
        <div class="text-center mt-5">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-primary"><i class="bi bi-arrow-left-short"></i> Kembali ke Home</a>
        </div>
    </section>
</div>