const SYNC_FIELDS = [
    'kegiatan',
    'pagu',
    'spm_sebelumnya',
    'spm_sekarang',
    'kasubbag',
    'sekretaris',
    'pa_kpa',
];

const NUMERIC_SYNC_FIELDS = new Set(['pagu', 'spm_sebelumnya', 'spm_sekarang']);

export default function spmForm(config) {
    return {
        jenisSurat: config.jenisSurat || 'surat_1',
        ukuranKertas: config.ukuranKertas || 'A4',
        s1: config.dataSurat1,
        s2: config.dataSurat2,
        manualEdited: {
            kegiatan: false,
            pagu: false,
            spm_sebelumnya: false,
            spm_sekarang: false,
            kasubbag: false,
            sekretaris: false,
            pa_kpa: false,
        },
        justSynced: false,
        syncTimer: null,

        init() {
            if (config.initializeManualFromDiff) {
                for (const field of SYNC_FIELDS) {
                    const s1Val = this.getSurat1Field(field);
                    const s2Val = this.getSurat2Field(field);

                    if (NUMERIC_SYNC_FIELDS.has(field)) {
                        if (this.toNumber(s2Val) !== this.toNumber(s1Val)) {
                            this.manualEdited[field] = true;
                        }
                    } else if (String(s2Val ?? '') !== String(s1Val ?? '')) {
                        this.manualEdited[field] = true;
                    }
                }
            } else if (this.jenisSurat === 'keduanya') {
                this.syncUneditedFields();
            }

            this.$watch('jenisSurat', (newMode) => {
                if (newMode === 'keduanya') {
                    this.syncUneditedFields();
                }
            });
        },

        getSurat1Field(field) {
            switch (field) {
                case 'kegiatan':
                    return this.s1.keuangan.kode_nama_kegiatan;
                case 'pagu':
                case 'spm_sebelumnya':
                case 'spm_sekarang':
                    return this.s1.keuangan[field];
                case 'kasubbag':
                case 'sekretaris':
                case 'pa_kpa':
                    return this.s1.uraian_pejabat[field];
                default:
                    return '';
            }
        },

        getSurat2Field(field) {
            switch (field) {
                case 'kegiatan':
                    return this.s2.keuangan.nama_kegiatan;
                case 'pagu':
                case 'spm_sebelumnya':
                case 'spm_sekarang':
                    return this.s2.keuangan[field];
                case 'kasubbag':
                case 'sekretaris':
                case 'pa_kpa':
                    return this.s2.uraian_pejabat[field];
                default:
                    return '';
            }
        },

        setSurat2Field(field, value) {
            switch (field) {
                case 'kegiatan':
                    this.s2.keuangan.nama_kegiatan = value;
                    break;
                case 'pagu':
                case 'spm_sebelumnya':
                case 'spm_sekarang':
                    this.s2.keuangan[field] = value;
                    break;
                case 'kasubbag':
                case 'sekretaris':
                case 'pa_kpa':
                    this.s2.uraian_pejabat[field] = value;
                    break;
            }
        },

        onSurat1Input(field) {
            if (this.jenisSurat !== 'keduanya') {
                return;
            }

            if (!this.manualEdited[field]) {
                this.setSurat2Field(field, this.getSurat1Field(field));
            }
        },

        onSurat2Input(field) {
            if (this.jenisSurat === 'keduanya') {
                this.manualEdited[field] = true;
            }
        },

        syncUneditedFields() {
            for (const field of SYNC_FIELDS) {
                if (this.manualEdited[field]) {
                    continue;
                }

                const s1Val = this.getSurat1Field(field);
                const s2Val = this.getSurat2Field(field);
                const s1HasValue = NUMERIC_SYNC_FIELDS.has(field)
                    ? this.toNumber(s1Val) !== 0
                    : String(s1Val ?? '').trim() !== '';
                const s2HasValue = NUMERIC_SYNC_FIELDS.has(field)
                    ? this.toNumber(s2Val) !== 0
                    : String(s2Val ?? '').trim() !== '';

                if (!s1HasValue && s2HasValue) {
                    this.manualEdited[field] = true;
                    continue;
                }

                this.setSurat2Field(field, s1Val);
            }
        },

        resyncFromSurat1() {
            for (const field of SYNC_FIELDS) {
                this.manualEdited[field] = false;
                this.setSurat2Field(field, this.getSurat1Field(field));
            }

            this.justSynced = true;

            if (this.syncTimer) {
                clearTimeout(this.syncTimer);
            }

            this.syncTimer = setTimeout(() => {
                this.justSynced = false;
            }, 2500);
        },

        hasManualEdits() {
            return Object.values(this.manualEdited).some(Boolean);
        },

        toNumber(value) {
            if (value === '' || value === null || value === undefined) {
                return 0;
            }

            const parsed = Number(value);

            return Number.isFinite(parsed) ? parsed : 0;
        },

        s1Jumlah() {
            return (
                this.toNumber(this.s1.keuangan.spm_sebelumnya) +
                this.toNumber(this.s1.keuangan.spm_sekarang)
            );
        },

        s1Sisa() {
            return this.toNumber(this.s1.keuangan.pagu) - this.s1Jumlah();
        },

        s2Jumlah() {
            return (
                this.toNumber(this.s2.keuangan.spm_sebelumnya) +
                this.toNumber(this.s2.keuangan.spm_sekarang)
            );
        },

        s2Sisa() {
            return this.toNumber(this.s2.keuangan.pagu) - this.s2Jumlah();
        },

        formatRupiah(value) {
            const num = this.toNumber(value);
            const sign = num < 0 ? '-' : '';
            const abs = Math.abs(num);
            const formatted = new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: Number.isInteger(abs) ? 0 : 2,
                maximumFractionDigits: 2,
            }).format(abs);

            return `${sign}Rp ${formatted}`;
        },

        setAllCeklis(target, value) {
            if (target === 's1') {
                for (let i = 1; i <= 18; i++) {
                    this.s1.ceklis[String(i)] = value;
                }

                return;
            }

            for (let i = 1; i <= 24; i++) {
                this.s2.ceklis[String(i)] = value;
            }

            for (const optionalKey of ['25', '26']) {
                if (value === '') {
                    this.s2.ceklis[optionalKey] = '';
                } else if (String(this.s2.item_tambahan[optionalKey] ?? '').trim() !== '') {
                    this.s2.ceklis[optionalKey] = value;
                }
            }
        },

        clearCeklisItem(target, number) {
            this[target].ceklis[String(number)] = '';
        },

        s1FilledCount() {
            let count = 0;

            for (let i = 1; i <= 18; i++) {
                if (this.s1.ceklis[String(i)]) {
                    count++;
                }
            }

            return count;
        },

        s2FilledCount() {
            let count = 0;

            for (let i = 1; i <= 26; i++) {
                if (this.s2.ceklis[String(i)]) {
                    count++;
                }
            }

            return count;
        },
    };
}
