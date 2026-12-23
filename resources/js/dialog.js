let urutan = 0;

function buatTombol(teks, kelas, saatDiklik) {
    const tombol = document.createElement('button');
    tombol.type = 'button';
    tombol.className = kelas;
    tombol.textContent = teks;
    tombol.addEventListener('click', saatDiklik);
    return tombol;
}

/** Dialog konfirmasi. Escape, klik di luar dialog, dan tombol batal menghasilkan false. */
export function tanya({ judul, isi = '', tombol = 'Lanjutkan', batal = 'Batal', bahaya = false }) {
    return new Promise((jawab) => {
        urutan += 1;
        const dialog = document.createElement('dialog');
        dialog.className = 'dialog-app';
        dialog.setAttribute('aria-labelledby', `dialog-judul-${urutan}`);

        const badan = document.createElement('div');
        badan.className = 'dialog-badan';

        const kepala = document.createElement('h2');
        kepala.id = `dialog-judul-${urutan}`;
        kepala.className = 'dialog-judul';
        kepala.textContent = judul;
        badan.append(kepala);

        if (isi) {
            const teks = document.createElement('p');
            teks.id = `dialog-isi-${urutan}`;
            teks.className = 'dialog-isi';
            teks.textContent = isi;
            dialog.setAttribute('aria-describedby', teks.id);
            badan.append(teks);
        }

        const aksi = document.createElement('div');
        aksi.className = 'dialog-aksi';
        const tombolBatal = buatTombol(batal, 'btn-secondary', () => dialog.close());
        const tombolYa = buatTombol(tombol, bahaya ? 'btn-danger' : 'btn-primary', () => dialog.close('ya'));
        aksi.append(tombolBatal, tombolYa);
        badan.append(aksi);
        dialog.append(badan);

        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });
        dialog.addEventListener('close', () => {
            dialog.remove();
            jawab(dialog.returnValue === 'ya');
        });

        document.body.append(dialog);
        dialog.showModal();
        // Pada aksi berbahaya, Enter yang tertekan tanpa sengaja harus berarti batal.
        (bahaya ? tombolBatal : tombolYa).focus();
    });
}
