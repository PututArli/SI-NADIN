/*
 * Formulir bertanda data-jaga-isian dibandingkan dengan isi awalnya. Selama ada perubahan
 * yang belum terkirim, meninggalkan halaman harus dikonfirmasi lebih dulu.
 */
import { tanya } from './dialog';

const isiAwal = new Map();
let bolehPergi = false;

function sidik(form) {
    const isi = [...new FormData(form)]
        .filter(([nama]) => nama !== '_token' && nama !== 'aksi_export')
        .map(([nama, nilai]) => [nama, nilai instanceof File ? nilai.name : nilai]);
    return JSON.stringify(isi);
}

export function izinkanPergi() {
    bolehPergi = true;
}

export function adaIsianBelumTersimpan(kecuali = null) {
    if (bolehPergi) {
        return false;
    }
    return [...isiAwal].some(([form, awal]) => form !== kecuali && form.isConnected && sidik(form) !== awal);
}

export function tanyaTinggalkanIsian() {
    return tanya({
        judul: 'Tinggalkan halaman ini?',
        isi: 'Isian yang belum disimpan akan hilang.',
        tombol: 'Tinggalkan',
        batal: 'Tetap di Sini',
        bahaya: true,
    });
}

export function pasangJagaIsian() {
    const catat = () => {
        document.querySelectorAll('form[data-jaga-isian]').forEach((form) => {
            // Isian yang baru saja ditolak server juga belum tersimpan.
            isiAwal.set(form, form.dataset.jagaIsian === 'gagal' ? null : sidik(form));
        });
    };
    // Alpine mengisi nilai awal formulir sesaat setelah halaman siap.
    document.addEventListener('alpine:initialized', () => setTimeout(catat, 100));

    window.addEventListener('beforeunload', (event) => {
        if (adaIsianBelumTersimpan()) {
            event.preventDefault();
        }
    });
}
