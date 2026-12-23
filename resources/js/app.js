import Alpine from 'alpinejs';
import { pasangJumlahNotifikasi, pasangTombolSalin } from './alat';
import { pasangJagaIsian } from './jaga-isian';
import { kirimForm, paskanTinggiPanel, pasangNavigasi } from './navigasi';
import { pasangToast } from './toast';

pasangNavigasi();
pasangJagaIsian();
pasangToast();
pasangTombolSalin();
pasangJumlahNotifikasi();
Alpine.directive('panel-pratinjau', (el) => paskanTinggiPanel(el));

/** Fokus masuk ke dialog saat dibuka, Tab berputar di dalamnya, lalu fokus kembali ke tombol pembuka. */
Alpine.directive('fokus-dialog', (el, { expression }, { evaluateLater, effect, cleanup }) => {
    const bacaStatus = evaluateLater(expression);
    let pemicu = null;

    const daftarFokus = () => [...el.querySelectorAll('a[href], button:not(:disabled), input:not(:disabled), select, textarea, [tabindex="0"]')]
        .filter((item) => item.getClientRects().length > 0);

    const putarTab = (event) => {
        const daftar = daftarFokus();
        if (event.key !== 'Tab' || daftar.length === 0) {
            return;
        }
        const ujung = event.shiftKey ? daftar[0] : daftar[daftar.length - 1];
        if (document.activeElement === ujung || !el.contains(document.activeElement)) {
            event.preventDefault();
            (event.shiftKey ? daftar[daftar.length - 1] : daftar[0]).focus();
        }
    };

    effect(() => bacaStatus((terbuka) => {
        if (terbuka && !pemicu) {
            pemicu = document.activeElement;
            document.addEventListener('keydown', putarTab);
            // x-show menampilkan dialog satu giliran setelah status berubah.
            setTimeout(() => daftarFokus()[0]?.focus(), 30);
        } else if (!terbuka && pemicu) {
            document.removeEventListener('keydown', putarTab);
            pemicu.focus();
            pemicu = null;
        }
    }));

    cleanup(() => document.removeEventListener('keydown', putarTab));
});

const BULAN_ID = [
    '',
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember',
];

function escapeHtml(text) {
    return String(text ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function formatTanggalIndonesia(isoDate) {
    if (!isoDate) {
        return '';
    }
    const parts = String(isoDate).split('-');
    if (parts.length !== 3) {
        return escapeHtml(isoDate);
    }
    const year = parseInt(parts[0], 10);
    const month = parseInt(parts[1], 10);
    const day = parseInt(parts[2], 10);
    if (Number.isNaN(year) || Number.isNaN(month) || Number.isNaN(day) || !BULAN_ID[month]) {
        return escapeHtml(isoDate);
    }
    return `${day} ${BULAN_ID[month]} ${year}`;
}

/** toISOString memakai UTC, sehingga sebelum pukul 07.00 WIB tanggalnya masih kemarin. */
function tanggalHariIni() {
    const kini = new Date();
    return [kini.getFullYear(), kini.getMonth() + 1, kini.getDate()].map((angka) => String(angka).padStart(2, '0')).join('-');
}

/** Diganti dalam satu kali jalan, supaya isian yang memuat {{...}} tidak ikut diganti. */
function isiVariabel(html, nilai) {
    return html.replace(/\{\{([^{}]+)\}\}/g, (token, kunci) => (Object.hasOwn(nilai, kunci) ? nilai[kunci] : token));
}

function paperWidthFor(size) {
    return size === 'F4' ? 813 : 794;
}

function paperMinHeightFor(size) {
    return size === 'F4' ? 1247 : 1123;
}

function containPreviewWheel(event, el) {
    if (!el || event.ctrlKey || event.metaKey) {
        return;
    }
    const canScrollY = el.scrollHeight > el.clientHeight + 1;
    const canScrollX = el.scrollWidth > el.clientWidth + 1;

    if (!canScrollY && !canScrollX) {
        event.preventDefault();
        return;
    }

    const deltaY = event.deltaY;
    const deltaX = event.deltaX;

    if (Math.abs(deltaY) >= Math.abs(deltaX)) {
        if (!canScrollY) {
            event.preventDefault();
            return;
        }
        const atTop = el.scrollTop <= 0 && deltaY < 0;
        const atBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 1 && deltaY > 0;
        if (atTop || atBottom) {
            event.preventDefault();
        }
    } else {
        if (!canScrollX) {
            event.preventDefault();
            return;
        }
        const atLeft = el.scrollLeft <= 0 && deltaX < 0;
        const atRight = el.scrollLeft + el.clientWidth >= el.scrollWidth - 1 && deltaX > 0;
        if (atLeft || atRight) {
            event.preventDefault();
        }
    }
}

function setBodyScrollLock(locked) {
    document.documentElement.classList.toggle('overflow-hidden', Boolean(locked));
    document.body.classList.toggle('overflow-hidden', Boolean(locked));
}

Alpine.data('themeControl', () => ({
    isDark: false,
    init() {
        this.isDark = document.documentElement.classList.contains('dark');
    },
    toggleTheme() {
        this.isDark = !this.isDark;
        document.documentElement.classList.toggle('dark', this.isDark);
        window.localStorage.setItem('sinadin_theme', this.isDark ? 'dark' : 'light');
    },
}));

Alpine.data('appShell', () => ({
    mobileOpen: false,
    isDark: false,
    init() {
        this.isDark = document.documentElement.classList.contains('dark');
        this.$watch('mobileOpen', (open) => setBodyScrollLock(open));
        // Menu ini hanya ada di layar sempit; tutup saat layar melebar agar halaman bisa digulir lagi.
        window.matchMedia('(min-width: 1024px)').addEventListener('change', () => this.closeMobile());
    },
    toggleTheme() {
        this.isDark = !this.isDark;
        document.documentElement.classList.toggle('dark', this.isDark);
        window.localStorage.setItem('sinadin_theme', this.isDark ? 'dark' : 'light');
    },
    openMobile() {
        this.mobileOpen = true;
    },
    closeMobile() {
        this.mobileOpen = false;
    },
}));

Alpine.data('menuTurun', () => ({
    terbuka: false,
    tutup(kembaliKeTombol = false) {
        if (this.terbuka && kembaliKeTombol) {
            this.$refs.tombol.focus();
        }
        this.terbuka = false;
    },
}));

Alpine.data('liveFilter', () => ({
    loading: false,
    error: '',
    hasActiveFilter: false,
    timer: null,
    controller: null,

    init() {
        this.updateActiveFlag();
    },

    updateActiveFlag() {
        const form = this.$refs.filterForm;
        if (!form) {
            return;
        }
        const data = new FormData(form);
        let active = false;
        for (const [, value] of data.entries()) {
            if (String(value).trim() !== '') {
                active = true;
                break;
            }
        }
        this.hasActiveFilter = active;
    },

    scheduleFetch(delay = 280) {
        this.updateActiveFlag();
        if (this.timer) {
            clearTimeout(this.timer);
        }
        this.timer = setTimeout(() => {
            this.fetchResults();
        }, delay);
    },

    async fetchResults() {
        const form = this.$refs.filterForm;
        const container = this.$refs.resultsContainer;
        if (!form || !container) {
            return;
        }

        this.updateActiveFlag();

        const params = new URLSearchParams();
        const formData = new FormData(form);
        for (const [key, value] of formData.entries()) {
            const trimmed = String(value).trim();
            if (trimmed !== '') {
                params.append(key, trimmed);
            }
        }

        const baseUrl = form.getAttribute('action') || window.location.pathname;
        const targetUrl = params.toString() ? `${baseUrl}?${params.toString()}` : baseUrl;

        if (this.controller) {
            this.controller.abort();
        }
        const controller = new AbortController();
        this.controller = controller;
        this.loading = true;
        this.error = '';

        try {
            const response = await fetch(targetUrl, {
                headers: {
                    Accept: 'text/html',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: controller.signal,
            });
            if (!response.ok) {
                throw new Error('Gagal memuat hasil filter.');
            }
            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const nextContainer = doc.querySelector('[data-filter-results]');
            if (!nextContainer) {
                // Sesi sudah berakhir: server menjawab dengan halaman masuk, bukan daftar.
                window.location.assign(targetUrl);
                return;
            }
            container.innerHTML = nextContainer.innerHTML;
            window.history.replaceState({}, '', targetUrl);
        } catch (err) {
            if (err.name !== 'AbortError') {
                this.error = 'Daftar gagal dimuat. Periksa koneksi, lalu ubah saringan sekali lagi.';
            }
        } finally {
            if (this.controller === controller) {
                this.loading = false;
            }
        }
    },

    resetFilters() {
        const form = this.$refs.filterForm;
        if (!form) {
            return;
        }
        form.querySelectorAll('input, select').forEach((el) => {
            if (el.tagName === 'SELECT') {
                el.selectedIndex = 0;
            } else {
                el.value = '';
            }
        });
        this.fetchResults();
    },
}));

Alpine.data('documentViewer', (config) => ({
    ukuranKertas: config.ukuranKertas || 'A4',
    previewScale: 0.78,
    zoomMode: 'fit',
    sheetHeight: paperMinHeightFor(config.ukuranKertas || 'A4'),
    fullscreenOpen: false,
    observer: null,

    init() {
        this.$watch('fullscreenOpen', (open) => setBodyScrollLock(open));
        this.$nextTick(() => {
            this.measureSheet();
            this.recalculateScale();
            this.bindObservers();
        });
    },

    handlePreviewWheel(event) {
        containPreviewWheel(event, this.$refs.previewHost);
    },

    openFullscreen() {
        this.fullscreenOpen = true;
    },

    closeFullscreen() {
        this.fullscreenOpen = false;
    },

    bindObservers() {
        if (typeof ResizeObserver === 'undefined') {
            window.addEventListener('resize', () => this.recalculateScale());
            return;
        }
        this.observer = new ResizeObserver(() => {
            this.measureSheet();
            if (this.zoomMode === 'fit') {
                this.recalculateScale();
            }
        });
        if (this.$refs.previewHost) {
            this.observer.observe(this.$refs.previewHost);
        }
        if (this.$refs.paperSheet) {
            this.observer.observe(this.$refs.paperSheet);
        }
    },

    measureSheet() {
        const sheet = this.$refs.paperSheet;
        const minH = paperMinHeightFor(this.ukuranKertas);
        this.sheetHeight = sheet ? Math.max(minH, sheet.scrollHeight, sheet.offsetHeight) : minH;
    },

    recalculateScale() {
        const host = this.$refs.previewHost;
        if (!host) {
            return;
        }
        const paperW = paperWidthFor(this.ukuranKertas);
        const available = Math.max(240, host.clientWidth - 48);
        this.previewScale = Math.min(1, Number((available / paperW).toFixed(4)));
    },

    setZoom(mode) {
        this.zoomMode = mode;
        if (mode === 'fit') {
            this.recalculateScale();
        } else {
            this.previewScale = Math.min(1.3, Math.max(0.4, parseFloat(mode)));
        }
    },

    zoomIn() {
        this.zoomMode = 'custom';
        this.previewScale = Math.min(1.3, Number((this.previewScale + 0.1).toFixed(2)));
    },

    zoomOut() {
        this.zoomMode = 'custom';
        this.previewScale = Math.max(0.4, Number((this.previewScale - 0.1).toFixed(2)));
    },

    get zoomPercent() {
        return Math.round(this.previewScale * 100) + '%';
    },

    get wrapperStyle() {
        const w = Math.floor(paperWidthFor(this.ukuranKertas) * this.previewScale);
        const h = Math.ceil(this.sheetHeight * this.previewScale);
        return `width: ${w}px; height: ${h}px;`;
    },
}));

Alpine.data('suratGenerator', (config) => ({
    templateHtml: config.templateHtml || '',
    schema: config.schema || [],
    instansi: config.instansi || {},
    pegawaiList: config.pegawaiList || [],
    selectedPegawaiId: config.selectedPegawaiId ? String(config.selectedPegawaiId) : '',
    userPegawaiId: config.userPegawaiId ? String(config.userPegawaiId) : '',
    tanggalSurat: config.tanggalSurat || '',
    nomorSuratOtomatis: config.nomorSuratOtomatis || '',
    nomorSuratManual: config.nomorSuratManual || '',
    isAdmin: Boolean(config.isAdmin),
    ukuranKertas: config.ukuranKertas || 'A4',
    previewNomorUrl: config.previewNomorUrl || '',
    formData: {},
    multiPickers: {},
    multiErrors: {},
    loadingNomor: false,
    errorNomor: '',
    submitting: false,
    aksiDikirim: '',
    previewScale: 0.78,
    zoomMode: 'fit',
    sheetHeight: paperMinHeightFor(config.ukuranKertas || 'A4'),
    fullscreenOpen: false,
    observer: null,

    init() {
        const initial = config.initialData || {};
        this.schema.forEach((field) => {
            const key = field.key;
            if (field.type === 'pegawai_multi') {
                const raw = Array.isArray(initial[key]) ? initial[key] : [];
                this.formData[key] = raw.map((item) => {
                    if (typeof item === 'object' && item !== null) {
                        return item;
                    }
                    const found = this.pegawaiList.find((p) => String(p.id) === String(item));
                    return found || null;
                }).filter(Boolean);
                this.multiPickers[key] = '';
                this.multiErrors[key] = '';
            } else {
                this.formData[key] = initial[key] !== undefined && initial[key] !== null
                    ? String(initial[key])
                    : (field.type === 'select' && Array.isArray(field.options) && field.options.length > 0 ? field.options[0] : '');
            }
        });

        this.$watch('fullscreenOpen', (open) => setBodyScrollLock(open));

        this.$nextTick(() => {
            this.measureSheet();
            this.recalculateScale();
            this.bindObservers();
        });
    },

    handlePreviewWheel(event) {
        containPreviewWheel(event, this.$refs.previewHost);
    },

    openFullscreen() {
        this.fullscreenOpen = true;
    },

    closeFullscreen() {
        this.fullscreenOpen = false;
    },

    bindObservers() {
        if (typeof ResizeObserver === 'undefined') {
            window.addEventListener('resize', () => this.recalculateScale());
            return;
        }
        this.observer = new ResizeObserver(() => {
            this.measureSheet();
            if (this.zoomMode === 'fit') {
                this.recalculateScale();
            }
        });
        if (this.$refs.previewHost) {
            this.observer.observe(this.$refs.previewHost);
        }
        if (this.$refs.paperSheet) {
            this.observer.observe(this.$refs.paperSheet);
        }
    },

    measureSheet() {
        const sheet = this.$refs.paperSheet;
        const minH = paperMinHeightFor(this.ukuranKertas);
        this.sheetHeight = sheet ? Math.max(minH, sheet.scrollHeight, sheet.offsetHeight) : minH;
    },

    recalculateScale() {
        if (this.zoomMode !== 'fit') {
            return;
        }
        const host = this.$refs.previewHost;
        if (!host) {
            return;
        }
        const paperWidthPx = paperWidthFor(this.ukuranKertas);
        const available = Math.max(240, host.clientWidth - 48);
        this.previewScale = Math.min(1, Number((available / paperWidthPx).toFixed(4)));
    },

    setZoom(mode) {
        this.zoomMode = mode;
        if (mode === 'fit') {
            this.recalculateScale();
        } else {
            this.previewScale = Math.min(1.3, Math.max(0.4, parseFloat(mode)));
        }
    },

    zoomIn() {
        this.zoomMode = 'custom';
        this.previewScale = Math.min(1.3, Number((this.previewScale + 0.1).toFixed(2)));
    },

    zoomOut() {
        this.zoomMode = 'custom';
        this.previewScale = Math.max(0.4, Number((this.previewScale - 0.1).toFixed(2)));
    },

    get zoomPercent() {
        return Math.round(this.previewScale * 100) + '%';
    },

    get wrapperStyle() {
        const w = Math.floor(paperWidthFor(this.ukuranKertas) * this.previewScale);
        const h = Math.ceil(this.sheetHeight * this.previewScale);
        return `width: ${w}px; height: ${h}px;`;
    },

    applyPegawaiAutofill(pegawaiId) {
        this.selectedPegawaiId = pegawaiId ? String(pegawaiId) : '';
        const pegawai = this.pegawaiList.find((p) => String(p.id) === this.selectedPegawaiId);
        if (!pegawai) {
            return;
        }
        this.schema.forEach((field) => {
            if (field.type === 'pegawai_multi') {
                return;
            }
            const source = field.autofill || (['nama', 'nip', 'pangkat_golongan', 'jabatan', 'unit_kerja', 'email', 'telepon'].includes(field.key) ? field.key : '');
            if (source && pegawai[source] !== undefined && pegawai[source] !== null) {
                this.formData[field.key] = String(pegawai[source]);
            }
        });
    },

    isiDataSaya() {
        if (!this.userPegawaiId) {
            return;
        }
        this.applyPegawaiAutofill(this.userPegawaiId);
    },

    addPegawaiToList(fieldKey) {
        const pickedId = String(this.multiPickers[fieldKey] || '');
        if (!pickedId) {
            return;
        }
        const pegawai = this.pegawaiList.find((p) => String(p.id) === pickedId);
        if (!pegawai) {
            return;
        }
        const current = Array.isArray(this.formData[fieldKey]) ? this.formData[fieldKey] : [];
        if (!current.some((item) => String(item.id) === pickedId)) {
            current.push(pegawai);
            this.formData[fieldKey] = current;
        }
        this.multiPickers[fieldKey] = '';
        this.multiErrors[fieldKey] = '';
        this.$nextTick(() => this.measureSheet());
    },

    removePegawaiFromList(fieldKey, index) {
        const current = Array.isArray(this.formData[fieldKey]) ? this.formData[fieldKey] : [];
        current.splice(index, 1);
        this.formData[fieldKey] = current;
        this.$nextTick(() => this.measureSheet());
    },

    async refreshNomorSurat() {
        if (!this.previewNomorUrl || !this.tanggalSurat) {
            return;
        }
        const tanggal = this.tanggalSurat;
        this.loadingNomor = true;
        this.errorNomor = '';
        try {
            const url = new URL(this.previewNomorUrl, window.location.origin);
            url.searchParams.set('tanggal', tanggal);
            const response = await fetch(url.toString(), {
                headers: { Accept: 'application/json' },
            });
            const data = response.ok ? await response.json() : null;
            if (!data?.nomor_surat) {
                throw new Error();
            }
            if (tanggal === this.tanggalSurat) {
                this.nomorSuratOtomatis = data.nomor_surat;
            }
        } catch {
            this.errorNomor = 'Contoh nomor belum bisa diperbarui. Nomor yang benar tetap dibuat saat surat disimpan.';
        } finally {
            this.loadingNomor = false;
        }
    },

    get activeNomorSurat() {
        if (this.isAdmin && this.nomorSuratManual.trim() !== '') {
            return this.nomorSuratManual.trim();
        }
        return this.nomorSuratOtomatis;
    },

    get formattedTanggalSurat() {
        return formatTanggalIndonesia(this.tanggalSurat) || '[Tanggal Surat]';
    },

    get tembusanList() {
        return String(this.formData.tembusan || '')
            .split(/\r?\n/)
            .map((baris) => baris.replace(/^\s*(tembusan\s*:|\d+[.)])\s*/i, '').trim())
            .filter((baris) => baris !== '' && baris !== '-');
    },

    renderPegawaiTableHtml(list) {
        if (!Array.isArray(list) || list.length === 0) {
            return '<p style="color:#52525B;"><em>[Pilih minimal satu pegawai di formulir]</em></p>';
        }
        if (config.jenisNaskah === 'penugasan' && list.length <= 3) {
            const identitas = [['Nama', 'nama'], ['NIP', 'nip'], ['Pangkat/Gol', 'pangkat_golongan'], ['Jabatan', 'jabatan']];
            const baris = list.map((item, idx) => identitas.map(([label, kunci]) => `<tr>
                <td style="width:6%;">${kunci === 'nama' ? `${idx + 1}.` : ''}</td>
                <td style="width:25%;">${label}</td>
                <td style="width:4%;">:</td>
                <td>${escapeHtml(item[kunci])}</td>
            </tr>`).join('')).join('');

            return `<table class="surat-bagian-table">${baris}</table>`;
        }
        const rows = list.map((item, idx) => {
            const unit = item.unit_kerja ? `<br>${escapeHtml(item.unit_kerja)}` : '';
            return `<tr>
                <td style="text-align:center;vertical-align:top;">${idx + 1}</td>
                <td style="vertical-align:top;"><strong>${escapeHtml(item.nama)}</strong><br>NIP ${escapeHtml(item.nip)}</td>
                <td style="vertical-align:top;">${escapeHtml(item.pangkat_golongan)}</td>
                <td style="vertical-align:top;">${escapeHtml(item.jabatan)}${unit}</td>
            </tr>`;
        }).join('');

        return `<table class="surat-pegawai-table">
            <thead>
                <tr>
                    <th style="width:7%;">No</th>
                    <th style="width:34%;">Nama / NIP</th>
                    <th style="width:24%;">Pangkat / Golongan</th>
                    <th style="width:35%;">Jabatan / Unit Kerja</th>
                </tr>
            </thead>
            <tbody>${rows}</tbody>
        </table>`;
    },

    get renderedBodyHtml() {
        const replacements = {
            nomor_surat: escapeHtml(this.activeNomorSurat),
            tanggal_surat: escapeHtml(this.formattedTanggalSurat),
            nama_instansi: escapeHtml(this.instansi.nama_instansi || ''),
            sub_instansi: escapeHtml(this.instansi.sub_instansi || ''),
            alamat_instansi: escapeHtml(this.instansi.alamat || ''),
            kontak_instansi: escapeHtml(this.instansi.kontak || ''),
            kota_instansi: escapeHtml(this.instansi.kota_instansi || 'Bandar Lampung'),
            nama_penandatangan: escapeHtml(this.instansi.nama_penandatangan || ''),
            nip_penandatangan: escapeHtml(this.instansi.nip_penandatangan || '-'),
            jabatan_penandatangan: escapeHtml(this.instansi.jabatan_penandatangan || ''),
        };

        this.schema.forEach((field) => {
            const token = field.key;
            const val = this.formData[field.key];
            if (field.type === 'pegawai_multi') {
                replacements[token] = this.renderPegawaiTableHtml(val);
            } else if (field.type === 'date') {
                replacements[token] = val ? escapeHtml(formatTanggalIndonesia(val)) : `<span style="background:#FEF3C7;padding:0 3px;">[${escapeHtml(field.label)}]</span>`;
            } else if (field.type === 'textarea') {
                replacements[token] = val && String(val).trim() !== ''
                    ? escapeHtml(val).replace(/\n/g, '<br>')
                    : `<span style="background:#FEF3C7;padding:0 3px;">[${escapeHtml(field.label)}]</span>`;
            } else {
                replacements[token] = val && String(val).trim() !== ''
                    ? escapeHtml(val)
                    : `<span style="background:#FEF3C7;padding:0 3px;">[${escapeHtml(field.label)}]</span>`;
            }
        });

        return isiVariabel(this.templateHtml, replacements);
    },

    submitWithAction(action) {
        if (this.submitting) {
            return;
        }

        const form = this.$refs.suratForm;
        if (!form) {
            return;
        }

        // Draf boleh belum lengkap; kolom wajib baru diperiksa saat surat dikirim.
        if (action === 'draf') {
            this.kirim(form, action);
            return;
        }

        let multiValid = true;
        this.schema.forEach((field) => {
            if (field.type !== 'pegawai_multi') {
                return;
            }
            const key = field.key;
            if (this.multiPickers[key]) {
                this.addPegawaiToList(key);
            }
            const list = Array.isArray(this.formData[key]) ? this.formData[key] : [];
            if (field.required && list.length === 0) {
                this.multiErrors[key] = (field.label || 'Daftar pegawai') + ' wajib memilih minimal 1 pegawai.';
                multiValid = false;
                const picker = document.getElementById('picker_' + key);
                if (picker) {
                    picker.focus();
                }
            } else {
                this.multiErrors[key] = '';
            }
        });

        if (!multiValid) {
            return;
        }

        if (!form.reportValidity()) {
            return;
        }

        this.kirim(form, action);
    },

    kirim(form, action) {
        this.$refs.aksiExportInput.value = action;
        this.aksiDikirim = action;
        this.submitting = true;
        this.$nextTick(async () => {
            this.submitting = await kirimForm(form);
        });
    },
}));

Alpine.data('templateEditor', (config) => ({
    activeTab: config.initialTab || 'editor',
    jenisNaskah: config.jenisNaskah || 'umum',
    formatNomor: config.formatNomor || '',
    mode: 'visual',
    htmlContent: config.initialHtml || '',
    kodeSurat: config.kodeSurat || 'UM.01.01',
    ukuranKertas: config.ukuranKertas || 'A4',
    tampilkanKop: Boolean(config.tampilkanKop),
    tampilkanTtd: Boolean(config.tampilkanTtd),
    instansi: config.instansi || {},
    previewScale: 0.68,
    zoomMode: 'fit',
    sheetHeight: paperMinHeightFor(config.ukuranKertas || 'A4'),
    fullscreenOpen: false,
    observer: null,
    fields: Array.isArray(config.initialFields) ? config.initialFields.map((f) => ({
        key: f.key || '',
        label: f.label || '',
        type: f.type || 'text',
        required: Boolean(f.required),
        autofill: f.autofill || '',
        placeholder: f.placeholder || '',
        optionsText: Array.isArray(f.options) ? f.options.join('\n') : '',
        expanded: false,
    })) : [],
    systemPlaceholders: config.systemPlaceholders || [],
    menujuIsianSalah: false,

    init() {
        this.$watch('fullscreenOpen', (open) => setBodyScrollLock(open));
        this.$nextTick(() => {
            if (this.$refs.visualCanvas) {
                this.$refs.visualCanvas.innerHTML = this.htmlContent;
            }
            this.measureSheet();
            this.recalculateScale();
            this.bindObservers();
        });
    },

    handlePreviewWheel(event) {
        containPreviewWheel(event, this.$refs.templatePreviewHost);
    },

    openFullscreen() {
        this.fullscreenOpen = true;
    },

    closeFullscreen() {
        this.fullscreenOpen = false;
    },

    bindObservers() {
        if (typeof ResizeObserver === 'undefined') {
            window.addEventListener('resize', () => this.recalculateScale());
            return;
        }
        this.observer = new ResizeObserver(() => {
            this.measureSheet();
            if (this.zoomMode === 'fit') {
                this.recalculateScale();
            }
        });
        if (this.$refs.templatePreviewHost) {
            this.observer.observe(this.$refs.templatePreviewHost);
        }
        if (this.$refs.paperSheet) {
            this.observer.observe(this.$refs.paperSheet);
        }
    },

    measureSheet() {
        const sheet = this.$refs.paperSheet;
        const minH = paperMinHeightFor(this.ukuranKertas);
        this.sheetHeight = sheet ? Math.max(minH, sheet.scrollHeight, sheet.offsetHeight) : minH;
    },

    recalculateScale() {
        if (this.zoomMode !== 'fit') {
            return;
        }
        const host = this.$refs.templatePreviewHost;
        if (!host) {
            return;
        }
        const paperWidthPx = paperWidthFor(this.ukuranKertas);
        const available = Math.max(240, host.clientWidth - 48);
        this.previewScale = Math.min(1, Number((available / paperWidthPx).toFixed(4)));
    },

    setZoom(mode) {
        this.zoomMode = mode;
        if (mode === 'fit') {
            this.recalculateScale();
        } else {
            this.previewScale = Math.min(1.3, Math.max(0.4, parseFloat(mode)));
        }
    },

    zoomIn() {
        this.zoomMode = 'custom';
        this.previewScale = Math.min(1.3, Number((this.previewScale + 0.1).toFixed(2)));
    },

    zoomOut() {
        this.zoomMode = 'custom';
        this.previewScale = Math.max(0.4, Number((this.previewScale - 0.1).toFixed(2)));
    },

    get zoomPercent() {
        return Math.round(this.previewScale * 100) + '%';
    },

    get wrapperStyle() {
        const w = Math.floor(paperWidthFor(this.ukuranKertas) * this.previewScale);
        const h = Math.ceil(this.sheetHeight * this.previewScale);
        return `width: ${w}px; height: ${h}px;`;
    },

    geserTab(arah) {
        const urutan = ['editor', 'fields', 'info'];
        this.activeTab = urutan[(urutan.indexOf(this.activeTab) + arah + urutan.length) % urutan.length];
        this.$nextTick(() => document.getElementById(`tab-${this.activeTab}`)?.focus());
    },

    /** Peramban tidak bisa menunjuk isian di tab yang tertutup, jadi tabnya dibuka lebih dulu. */
    bukaTabIsianSalah(event) {
        const isian = event.target;
        const tab = isian.closest('[data-tab]')?.dataset.tab;
        if (!tab || tab === this.activeTab) {
            return;
        }
        event.preventDefault();
        if (this.menujuIsianSalah) {
            return;
        }
        this.menujuIsianSalah = true;
        setTimeout(() => {
            this.activeTab = tab;
            setTimeout(() => {
                this.menujuIsianSalah = false;
                isian.reportValidity();
            }, 50);
        });
    },

    syncFromVisual() {
        if (this.$refs.visualCanvas) {
            this.htmlContent = this.$refs.visualCanvas.innerHTML;
            this.$nextTick(() => this.measureSheet());
        }
    },

    switchMode(nextMode) {
        if (this.mode === 'visual') {
            this.syncFromVisual();
        }
        this.mode = nextMode;
        if (nextMode === 'visual') {
            this.$nextTick(() => {
                if (this.$refs.visualCanvas) {
                    this.$refs.visualCanvas.innerHTML = this.htmlContent;
                }
            });
        }
    },

    execFormat(command, value = null) {
        if (this.mode !== 'visual' || !this.$refs.visualCanvas) {
            return;
        }
        this.$refs.visualCanvas.focus();
        document.execCommand(command, false, value);
        this.syncFromVisual();
    },

    insertPlaceholder(key) {
        const token = `{{${key}}}`;
        if (this.mode === 'visual' && this.$refs.visualCanvas) {
            this.$refs.visualCanvas.focus();
            document.execCommand('insertText', false, token);
            this.syncFromVisual();
        } else if (this.$refs.sourceTextarea) {
            const el = this.$refs.sourceTextarea;
            const start = el.selectionStart || 0;
            const end = el.selectionEnd || 0;
            this.htmlContent = this.htmlContent.slice(0, start) + token + this.htmlContent.slice(end);
            this.$nextTick(() => {
                el.focus();
                el.setSelectionRange(start + token.length, start + token.length);
            });
        }
    },

    insertIdentitasTable() {
        const snippet = '<table class="surat-identitas-table"><tr><td style="width:28%;">Nama</td><td style="width:3%;">:</td><td>{{nama}}</td></tr><tr><td>NIP</td><td>:</td><td>{{nip}}</td></tr><tr><td>Pangkat / Golongan</td><td>:</td><td>{{pangkat_golongan}}</td></tr><tr><td>Jabatan</td><td>:</td><td>{{jabatan}}</td></tr><tr><td>Unit Kerja</td><td>:</td><td>{{unit_kerja}}</td></tr></table><p></p>';
        if (this.mode === 'visual' && this.$refs.visualCanvas) {
            this.$refs.visualCanvas.focus();
            document.execCommand('insertHTML', false, snippet);
            this.syncFromVisual();
        } else {
            this.htmlContent += '\n' + snippet;
        }
    },

    addField() {
        this.fields.push({
            key: '',
            label: '',
            type: 'text',
            required: true,
            autofill: '',
            placeholder: '',
            optionsText: '',
            expanded: true,
        });
    },

    addPresetIdentitas() {
        const presets = [
            { key: 'nama', label: 'Nama Lengkap', type: 'text', required: true, autofill: 'nama', placeholder: 'Nama pegawai' },
            { key: 'nip', label: 'NIP', type: 'text', required: true, autofill: 'nip', placeholder: 'Nomor Induk Pegawai' },
            { key: 'pangkat_golongan', label: 'Pangkat / Golongan', type: 'text', required: true, autofill: 'pangkat_golongan', placeholder: 'Pangkat/Golongan' },
            { key: 'jabatan', label: 'Jabatan', type: 'text', required: true, autofill: 'jabatan', placeholder: 'Jabatan' },
            { key: 'unit_kerja', label: 'Unit Kerja', type: 'text', required: true, autofill: 'unit_kerja', placeholder: 'Unit kerja' },
        ];
        presets.forEach((p) => {
            if (!this.fields.some((f) => f.key === p.key)) {
                this.fields.push({ ...p, optionsText: '', expanded: false });
            }
        });
    },

    removeField(index) {
        this.fields.splice(index, 1);
    },

    moveField(index, direction) {
        const target = index + direction;
        if (target < 0 || target >= this.fields.length) {
            return;
        }
        const item = this.fields[index];
        this.fields.splice(index, 1);
        this.fields.splice(target, 0, item);
    },

    autoKeyFromLabel(field) {
        if (field.key.trim() !== '') {
            return;
        }
        field.key = field.label
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '_')
            .replace(/^_+|_+$/g, '');
    },

    get fontNaskah() {
        return this.jenisNaskah === 'pengaturan'
            ? "'Bookman Old Style', Georgia, serif"
            : (config.fontBawaan || 'Arial, Helvetica, sans-serif');
    },

    get tanggalContoh() {
        return formatTanggalIndonesia(tanggalHariIni());
    },

    get renderedPreviewHtml() {
        const kodeWilayah = this.instansi.kode_wilayah || 'W.9';
        const kode = (this.kodeSurat || 'UM.01.01').toUpperCase();
        const kini = new Date();
        const romawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        const bagianNomor = {
            kode_wilayah: kodeWilayah,
            kode_surat: kode,
            nomor_urut: '1',
            bulan_romawi: romawi[kini.getMonth()],
            bulan_angka: String(kini.getMonth() + 1).padStart(2, '0'),
            tahun: String(kini.getFullYear()),
        };
        const pola = this.formatNomor.trim() || config.formatNomorBawaan || '{{kode_wilayah}}-{{kode_surat}}-{{nomor_urut}}';
        const replacements = {
            nomor_surat: escapeHtml(isiVariabel(pola, bagianNomor)),
            tanggal_surat: this.tanggalContoh,
            nama_instansi: escapeHtml(this.instansi.nama_instansi || ''),
            sub_instansi: escapeHtml(this.instansi.sub_instansi || ''),
            alamat_instansi: escapeHtml(this.instansi.alamat || ''),
            kontak_instansi: escapeHtml(this.instansi.kontak || ''),
            kota_instansi: escapeHtml(this.instansi.kota_instansi || 'Bandar Lampung'),
            nama_penandatangan: escapeHtml(this.instansi.nama_penandatangan || ''),
            nip_penandatangan: escapeHtml(this.instansi.nip_penandatangan || '-'),
            jabatan_penandatangan: escapeHtml(this.instansi.jabatan_penandatangan || ''),
        };

        this.fields.forEach((field) => {
            const key = (field.key || '').trim();
            if (!key) {
                return;
            }
            if (field.type === 'pegawai_multi') {
                replacements[key] = `<table class="surat-pegawai-table">
                    <thead><tr><th style="width:7%;">No</th><th style="width:34%;">Nama / NIP</th><th style="width:24%;">Pangkat / Golongan</th><th style="width:35%;">Jabatan / Unit Kerja</th></tr></thead>
                    <tbody><tr><td style="text-align:center;">1</td><td><strong>[Nama Pegawai]</strong><br>NIP [NIP Pegawai]</td><td>[Pangkat/Gol]</td><td>[Jabatan / Unit Kerja]</td></tr></tbody>
                </table>`;
            } else {
                const label = field.label || key;
                replacements[key] = `<span style="background:#FEF3C7;padding:0 3px;">[${escapeHtml(label)}]</span>`;
            }
        });

        return isiVariabel(this.htmlContent || '', replacements);
    },

    get serializedSchema() {
        const payload = this.fields.map((f) => {
            const item = {
                key: f.key,
                label: f.label,
                type: f.type,
                required: Boolean(f.required),
            };
            if (f.autofill && f.type !== 'pegawai_multi') {
                item.autofill = f.autofill;
            }
            if (f.placeholder && f.placeholder.trim() !== '') {
                item.placeholder = f.placeholder.trim();
            }
            if (f.type === 'select') {
                item.options = f.optionsText
                    .split('\n')
                    .map((s) => s.trim())
                    .filter(Boolean);
            }
            return item;
        });

        return JSON.stringify(payload);
    },

    prepareSubmit() {
        if (this.mode === 'visual') {
            this.syncFromVisual();
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();
