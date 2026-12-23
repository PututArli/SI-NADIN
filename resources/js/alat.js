import { toast } from './toast';

/** navigator.clipboard hanya tersedia di HTTPS dan localhost; di jaringan kantor lewat HTTP dipakai cara lama. */
async function salinTeks(teks) {
    if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(teks);
        return;
    }
    const bantu = document.createElement('textarea');
    bantu.value = teks;
    bantu.setAttribute('readonly', '');
    bantu.className = 'sr-only';
    document.body.append(bantu);
    bantu.select();
    const berhasil = document.execCommand('copy');
    bantu.remove();
    if (!berhasil) {
        throw new Error();
    }
}

export function pasangTombolSalin() {
    document.addEventListener('click', async (event) => {
        const tombol = event.target.closest('button[data-salin]');
        if (!tombol) {
            return;
        }
        try {
            await salinTeks(tombol.dataset.salin);
            toast(tombol.dataset.salinPesan || 'Tersalin.');
        } catch {
            toast('Peramban menolak penyalinan. Pilih teksnya, lalu salin sendiri.');
        }
        tombol.focus();
    });
}

/** Jumlah diperbarui saat pengguna kembali ke tab ini, bukan berkala, supaya sesi yang ditinggal tetap bisa berakhir. */
export function pasangJumlahNotifikasi() {
    const lencana = document.querySelectorAll('[data-jumlah-notifikasi]');
    if (lencana.length === 0) {
        return;
    }
    document.addEventListener('visibilitychange', async () => {
        if (document.visibilityState !== 'visible') {
            return;
        }
        try {
            const respons = await fetch(lencana[0].dataset.jumlahNotifikasi, { headers: { Accept: 'application/json' } });
            if (!respons.ok) {
                return;
            }
            const { jumlah } = await respons.json();
            lencana.forEach((item) => {
                item.hidden = jumlah === 0;
                item.querySelector('[data-angka]').textContent = jumlah > 99 ? '99+' : jumlah;
            });
        } catch {
            // Tanpa koneksi, angka terakhir tetap ditampilkan.
        }
    });
}
