/*
 * Halaman formulir tidak ditinggalkan di riwayat peramban. Setelah batal atau simpan,
 * tombol kembali membuka halaman sebelum formulir, bukan formulirnya lagi.
 */

function alamatSebelumnya() {
    if (window.navigation?.currentEntry) {
        const urutan = window.navigation.currentEntry.index;
        return urutan > 0 ? window.navigation.entries()[urutan - 1]?.url : null;
    }
    return window.history.length > 1 ? document.referrer : null;
}

export function bukaHalaman(alamat) {
    const tujuan = new URL(alamat, window.location.href);
    const sebelumnya = alamatSebelumnya();

    if (tujuan.pathname === window.location.pathname) {
        // Tanpa parameter baru, saringan dan nomor halaman yang sedang dipakai dipertahankan.
        window.location.replace(tujuan.search ? tujuan.href : window.location.href);
        return;
    }
    if (sebelumnya && new URL(sebelumnya).origin === tujuan.origin && new URL(sebelumnya).pathname === tujuan.pathname) {
        window.history.back();
        return;
    }
    window.location.replace(tujuan.href);
}

function tampilkanGagalKirim(form) {
    form.querySelector('[data-gagal-kirim]')?.remove();
    const pesan = document.createElement('p');
    pesan.dataset.gagalKirim = '';
    pesan.setAttribute('role', 'alert');
    pesan.className = 'rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-[#B91C1C]';
    pesan.textContent = 'Server tidak dapat dihubungi. Isian Anda masih ada, silakan kirim lagi.';
    form.append(pesan);
}

export async function kirimForm(form, tombol = null) {
    const data = new FormData(form);
    if (tombol?.name) {
        data.append(tombol.name, tombol.value);
    }

    let respons;
    let isi;
    try {
        respons = await fetch(form.getAttribute('action'), {
            method: 'POST',
            body: data,
            headers: { Accept: 'text/html', 'X-Navigasi': '1' },
        });
        isi = await respons.text();
    } catch {
        tampilkanGagalKirim(form);
        return false;
    }

    if (respons.headers.get('X-Navigasi') === '1') {
        bukaHalaman(JSON.parse(isi).tujuan);
        return true;
    }

    // Halaman galat (403, 419, 500) ditampilkan apa adanya; formulir tidak dikirim ulang.
    document.open();
    document.write(isi);
    document.close();
    return true;
}

export function pasangNavigasi() {
    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (event.defaultPrevented || form.method.toLowerCase() !== 'post') {
            return;
        }
        event.preventDefault();
        if (form.hasAttribute('aria-busy')) {
            return;
        }

        const tombol = event.submitter;
        form.setAttribute('aria-busy', 'true');
        const kiriman = kirimForm(form, tombol);
        if (tombol) {
            tombol.disabled = true;
        }
        if (!(await kiriman)) {
            form.removeAttribute('aria-busy');
            if (tombol) {
                tombol.disabled = false;
            }
        }
    });

    document.addEventListener('click', (event) => {
        const tautan = event.target.closest('a[href]');
        if (!tautan || event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
            return;
        }
        const dariFormulir = document.querySelector('[data-halaman-formulir]') !== null;
        if (!tautan.hasAttribute('data-kembali') && !dariFormulir) {
            return;
        }
        if (tautan.origin !== window.location.origin || tautan.target === '_blank' || tautan.hasAttribute('download') || tautan.getAttribute('href').startsWith('#')) {
            return;
        }
        event.preventDefault();
        bukaHalaman(tautan.href);
    });

    // Salinan halaman dari memori peramban bisa memuat data lama, misalnya tombol yang masih terkunci.
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            window.location.reload();
        }
    });

    window.addEventListener('load', () => {
        document.querySelector('[data-unduh-otomatis]')?.click();
    });
}

/** Panel pratinjau selalu berakhir di dalam layar, juga saat halaman belum digulir. */
export function paskanTinggiPanel(panel) {
    const JARAK_ATAS = 80;
    const JARAK_BAWAH = 16;
    const layarLebar = window.matchMedia('(min-width: 1024px)');

    const hitung = () => {
        if (!layarLebar.matches) {
            panel.style.height = '';
            return;
        }
        const wadah = panel.parentElement.getBoundingClientRect();
        const kolomIsian = panel.previousElementSibling?.getBoundingClientRect();
        const batasBawah = window.innerHeight - JARAK_BAWAH;
        const tinggiAwal = batasBawah - (wadah.top + window.scrollY);
        const tinggiSekarang = Math.min(batasBawah, kolomIsian?.bottom ?? batasBawah) - Math.max(wadah.top, JARAK_ATAS);
        panel.style.height = `${Math.max(320, tinggiAwal, tinggiSekarang)}px`;
    };

    hitung();
    window.addEventListener('scroll', hitung, { passive: true });
    window.addEventListener('resize', hitung);
}
