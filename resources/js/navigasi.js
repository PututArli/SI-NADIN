/*
 * Halaman formulir tidak ditinggalkan di riwayat peramban. Setelah batal atau simpan,
 * tombol kembali membuka halaman sebelum formulir, bukan formulirnya lagi.
 */
import { tanya } from './dialog';
import { adaIsianBelumTersimpan, izinkanPergi, tanyaTinggalkanIsian } from './jaga-isian';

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
    izinkanPergi();

    if (tujuan.pathname === window.location.pathname) {
        // Tanpa parameter baru, saringan dan nomor halaman yang sedang dipakai dipertahankan.
        const halamanIni = new URL(tujuan.search ? tujuan.href : window.location.href);
        // Selama alamat masih memuat #bagian, peramban hanya menggulir dan tidak memuat ulang.
        halamanIni.hash = '';
        window.location.replace(halamanIni.href);
        return;
    }
    if (sebelumnya && new URL(sebelumnya).origin === tujuan.origin && new URL(sebelumnya).pathname === tujuan.pathname) {
        window.history.back();
        return;
    }
    window.location.replace(tujuan.href);
}

function tampilkanGagalKirim(form, teks, tautan = null) {
    form.querySelector('[data-gagal-kirim]')?.remove();
    const pesan = document.createElement('p');
    pesan.dataset.gagalKirim = '';
    pesan.setAttribute('role', 'alert');
    pesan.className = 'rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-[#B91C1C]';
    pesan.textContent = teks;
    if (tautan) {
        const masuk = document.createElement('a');
        masuk.href = tautan;
        masuk.target = '_blank';
        masuk.rel = 'noopener';
        masuk.className = 'font-semibold underline';
        masuk.textContent = 'Masuk di tab baru';
        pesan.append(' ', masuk);
    }
    form.append(pesan);
    pesan.scrollIntoView({ block: 'nearest' });
}

/** Mengembalikan alamat halaman masuk jika sesi sudah berakhir, atau null setelah token diperbarui. */
async function perbaruiToken() {
    const respons = await fetch(window.location.href, { headers: { Accept: 'text/html' } });
    if (new URL(respons.url).pathname !== window.location.pathname) {
        return respons.url;
    }
    const halaman = new DOMParser().parseFromString(await respons.text(), 'text/html');
    const token = halaman.querySelector('input[name="_token"]')?.value;
    if (token) {
        document.querySelectorAll('input[name="_token"]').forEach((input) => {
            input.value = token;
        });
    }
    return null;
}

const PESAN_SESI = 'Sesi Anda sudah berakhir, tetapi isian di halaman ini masih ada. Masuk lagi, lalu kembali ke tab ini dan kirim ulang.';

export async function kirimForm(form, tombol = null, ulangan = false) {
    const data = new FormData(form);
    const adaIsian = form.querySelector('input:not([type="hidden"]), select, textarea') !== null;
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

        // Token formulir kedaluwarsa: ambil yang baru, lalu kirim sekali lagi.
        if (respons.status === 419 && !ulangan) {
            const halamanMasuk = await perbaruiToken();
            if (!halamanMasuk) {
                return kirimForm(form, tombol, true);
            }
            if (adaIsian) {
                tampilkanGagalKirim(form, PESAN_SESI, halamanMasuk);
                return false;
            }
            bukaHalaman(halamanMasuk);
            return true;
        }
    } catch {
        tampilkanGagalKirim(form, 'Server tidak dapat dihubungi. Isian Anda masih ada, silakan kirim lagi.');
        return false;
    }

    if (respons.headers.get('X-Navigasi') === '1') {
        const tujuan = new URL(JSON.parse(isi).tujuan, window.location.href);
        if (tujuan.pathname === '/login' && window.location.pathname !== '/login' && adaIsian) {
            tampilkanGagalKirim(form, PESAN_SESI, tujuan.href);
            return false;
        }
        bukaHalaman(tujuan.href);
        return true;
    }

    // Halaman galat (403, 419, 500) ditampilkan apa adanya; formulir tidak dikirim ulang.
    izinkanPergi();
    document.open();
    document.write(isi);
    document.close();
    return true;
}

async function disetujuiPengguna(form) {
    if (adaIsianBelumTersimpan(form) && !(await tanyaTinggalkanIsian())) {
        return false;
    }
    const { konfirmasi, konfirmasiJudul, konfirmasiTombol, konfirmasiBahaya } = form.dataset;
    if (!konfirmasiJudul) {
        return true;
    }
    return tanya({
        judul: konfirmasiJudul,
        isi: konfirmasi,
        tombol: konfirmasiTombol,
        bahaya: konfirmasiBahaya !== undefined,
    });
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
        if (!(await disetujuiPengguna(form))) {
            form.removeAttribute('aria-busy');
            return;
        }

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

    document.addEventListener('click', async (event) => {
        const tautan = event.target.closest('a[href]');
        if (!tautan || event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
            return;
        }
        if (tautan.target === '_blank' || tautan.hasAttribute('download') || tautan.getAttribute('href').startsWith('#')) {
            return;
        }

        const satuSitus = tautan.origin === window.location.origin;
        const dariFormulir = document.querySelector('[data-halaman-formulir]') !== null;
        const gantiRiwayat = satuSitus && (tautan.hasAttribute('data-kembali') || dariFormulir);
        const perluTanya = adaIsianBelumTersimpan();
        if (!gantiRiwayat && !perluTanya) {
            return;
        }

        event.preventDefault();
        if (perluTanya && !(await tanyaTinggalkanIsian())) {
            return;
        }
        if (gantiRiwayat) {
            bukaHalaman(tautan.href);
            return;
        }
        izinkanPergi();
        window.location.assign(tautan.href);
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
