<section>
    <h2>Dashboard</h2>
    <p>Selamat datang di aplikasi PHP Modular.</p>
    <p>Silakan pilih menu untuk melanjutkan.</p>
</section>

<h3>Pengujian Library Function</h3>

<p>Harga: <?= formatRupiah(150000); ?></p>

<p>Diskon: <?= formatRupiah(hitungDiskon(200000, 15)); ?></p>

<p>Email valid:
    <?= validasiEmail('contoh@gmail.com') ? 'Ya' : 'Tidak'; ?>
</p>

<p>
    <?= e(ringkasTeks('Belajar PHP modularisasi dan penggunaan function.', 20)); ?>
</p>