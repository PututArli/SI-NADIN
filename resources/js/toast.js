const LAMA_TAMPIL = 8000;
let wadah = null;

/** Wadah dipasang lebih dulu; pembaca layar hanya membacakan isi yang masuk ke wadah yang sudah ada. */
function siapkanWadah() {
    if (!wadah?.isConnected) {
        wadah = document.createElement('div');
        wadah.className = 'toast-wadah';
        wadah.setAttribute('role', 'status');
        wadah.setAttribute('aria-live', 'polite');
        document.body.append(wadah);
    }
    return wadah;
}

export function toast(teks) {
    const kotak = document.createElement('div');
    kotak.className = 'toast';

    const isi = document.createElement('p');
    isi.className = 'toast-isi';
    isi.textContent = teks;

    const tutup = document.createElement('button');
    tutup.type = 'button';
    tutup.className = 'btn-ghost shrink-0';
    tutup.textContent = 'Tutup';
    tutup.setAttribute('aria-label', 'Tutup pemberitahuan');
    tutup.addEventListener('click', () => kotak.remove());

    kotak.append(isi, tutup);

    let pengatur = null;
    const jalankan = () => {
        clearTimeout(pengatur);
        pengatur = setTimeout(() => kotak.remove(), LAMA_TAMPIL);
    };
    const tahan = () => clearTimeout(pengatur);
    kotak.addEventListener('mouseenter', tahan);
    kotak.addEventListener('focusin', tahan);
    kotak.addEventListener('mouseleave', jalankan);
    kotak.addEventListener('focusout', jalankan);

    siapkanWadah().append(kotak);
    jalankan();
}

export function pasangToast() {
    siapkanWadah();
    const pesan = document.querySelector('[data-pesan-sukses]')?.textContent.trim();
    if (pesan) {
        setTimeout(() => toast(pesan), 150);
    }
}
