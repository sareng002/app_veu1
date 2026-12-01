<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

type PdkItem = {
    id: number;
    nik: string;
    kk: string;
    nama: string;
    kelamin: string;
    tempat_lahir: string;
    tgl_lahir: string;
    alamat: string;
    pekerjaan: string;
    agama: string;
    pendidikan: string;
    SHDK: string;
    status: string;
};

type PdkOptions = {
    kelamin: string[];
    agama: string[];
    SHDK: string[];
    pekerjaan: string[];
    pendidikan: string[];
    status: string[];
};

const props = defineProps<{
    item: PdkItem;
    options: PdkOptions;
}>();

const page = usePage<{ flash?: { success?: string; error?: string } }>();

type AlertState = {
    type: 'success' | 'error';
    message: string;
} | null;

const alertMessage = ref<AlertState>(null);

const showAlert = (type: 'success' | 'error', message: string) => {
    alertMessage.value = { type, message };
};

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) {
            showAlert('success', flash.success);
        } else if (flash?.error) {
            showAlert('error', flash.error);
        }
    },
    { immediate: true, deep: true },
);

const matchOptionValue = (rawVal: string | null | undefined, optionList: string[] = []) => {
    const clean = (rawVal ?? '').trim();
    if (!clean) return '';

    const exact = optionList.find((opt) => opt === clean);
    if (exact) return exact;

    const caseInsensitive = optionList.find((opt) => opt.toLowerCase() === clean.toLowerCase());
    if (caseInsensitive) return caseInsensitive;

    return clean;
};

const form = useForm({
    nik: props.item.nik ?? '',
    kk: props.item.kk ?? '',
    nama: props.item.nama ?? '',
    kelamin: matchOptionValue(props.item.kelamin, props.options.kelamin),
    tempat_lahir: props.item.tempat_lahir ?? '',
    tgl_lahir: props.item.tgl_lahir ? String(props.item.tgl_lahir).slice(0, 10) : '',
    alamat: props.item.alamat ?? '',
    pekerjaan: matchOptionValue(props.item.pekerjaan, props.options.pekerjaan),
    agama: matchOptionValue(props.item.agama, props.options.agama),
    pendidikan: matchOptionValue(props.item.pendidikan, props.options.pendidikan),
    SHDK: matchOptionValue(props.item.SHDK, props.options.SHDK),
    status: String(props.item.status ?? '1').trim(),
});

const formatErrorsSummary = (errors: Record<string, string>) => {
    const messages = Object.values(errors).filter(Boolean);
    if (messages.length === 0) return 'Terjadi kesalahan saat memperbarui data. Periksa kembali isian form.';
    return messages.join(' • ');
};

const submit = () => {
    alertMessage.value = null;

    form.put(`/data-penduduk/${props.item.id}`, {
        onError: (errors) => {
            showAlert('error', `Gagal memperbarui data: ${formatErrorsSummary(errors)}`);
        },
    });
};
</script>

<template>
    <Head :title="`Edit Data PDK - ${props.item.nama}`" />

    <div class="flex min-h-screen w-full min-w-0 flex-1 flex-col gap-5 overflow-x-clip bg-gray-100 p-4 text-gray-900 transition-colors duration-200 md:p-6 dark:bg-neutral-950 dark:text-neutral-100">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <div>
                    <h1 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Edit Data Penduduk (ID #{{ props.item.id }})
                    </h1>
                    <p class="text-xs text-gray-500 dark:text-neutral-400">
                        NIK: {{ props.item.nik }} · {{ props.item.nama }}
                    </p>
                </div>
                <span class="rounded-full border border-amber-500/40 bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">
                    Mode Edit
                </span>
            </div>

            <Link
                href="/data-penduduk"
                class="rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-200 dark:hover:bg-neutral-800"
            >
                ← Kembali ke Daftar
            </Link>
        </div>

        <div
            v-if="alertMessage"
            role="alert"
            class="flex items-start justify-between gap-3 rounded-xl border px-4 py-3 text-sm"
            :class="
                alertMessage.type === 'success'
                    ? 'border-emerald-300 bg-emerald-50 text-emerald-900 dark:border-emerald-500/40 dark:bg-emerald-500/10 dark:text-emerald-200'
                    : 'border-red-300 bg-red-50 text-red-900 dark:border-red-500/40 dark:bg-red-500/10 dark:text-red-200'
            "
        >
            <div class="flex items-center gap-2.5">
                <span
                    class="inline-block h-2.5 w-2.5 shrink-0 rounded-full"
                    :class="alertMessage.type === 'success' ? 'bg-emerald-500 dark:bg-emerald-400' : 'bg-red-500 dark:bg-red-400'"
                />
                <span>{{ alertMessage.message }}</span>
            </div>
            <button
                type="button"
                @click="alertMessage = null"
                aria-label="Tutup pesan"
                class="rounded px-1.5 py-0.5 text-xs opacity-75 transition hover:opacity-100"
            >
                ✕
            </button>
        </div>

        <form
            @submit.prevent="submit"
            class="w-full rounded-xl border border-amber-500/50 bg-white p-4 shadow-2xs transition-colors duration-200 md:p-5 dark:bg-neutral-900/70"
        >
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-medium text-gray-700 dark:text-neutral-300">NIK</label>
                    <input
                        v-model="form.nik"
                        type="text"
                        placeholder="16 digit NIK"
                        class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 transition focus:border-gray-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:placeholder:text-neutral-500 dark:focus:border-neutral-400"
                    />
                    <span v-if="form.errors.nik" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.nik }}</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-medium text-gray-700 dark:text-neutral-300">No. KK</label>
                    <input
                        v-model="form.kk"
                        type="text"
                        placeholder="16 digit No. KK"
                        class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 transition focus:border-gray-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:placeholder:text-neutral-500 dark:focus:border-neutral-400"
                    />
                    <span v-if="form.errors.kk" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.kk }}</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-medium text-gray-700 dark:text-neutral-300">Nama Lengkap</label>
                    <input
                        v-model="form.nama"
                        type="text"
                        placeholder="Nama lengkap"
                        class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 transition focus:border-gray-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:placeholder:text-neutral-500 dark:focus:border-neutral-400"
                    />
                    <span v-if="form.errors.nama" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.nama }}</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-medium text-gray-700 dark:text-neutral-300">Jenis Kelamin</label>
                    <select
                        v-model="form.kelamin"
                        class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 transition focus:border-gray-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-neutral-400"
                    >
                        <option value="" disabled>Pilih kelamin</option>
                        <option v-for="jk in props.options.kelamin" :key="jk" :value="jk">
                            {{ jk === 'Laki-laki' ? 'L (Laki-laki)' : jk === 'Perempuan' ? 'P (Perempuan)' : jk }}
                        </option>
                    </select>
                    <span v-if="form.errors.kelamin" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.kelamin }}</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-medium text-gray-700 dark:text-neutral-300">Tempat Lahir</label>
                    <input
                        v-model="form.tempat_lahir"
                        type="text"
                        placeholder="Tempat lahir"
                        class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 transition focus:border-gray-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:placeholder:text-neutral-500 dark:focus:border-neutral-400"
                    />
                    <span v-if="form.errors.tempat_lahir" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.tempat_lahir }}</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-medium text-gray-700 dark:text-neutral-300">Tanggal Lahir</label>
                    <input
                        v-model="form.tgl_lahir"
                        type="date"
                        class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 transition focus:border-gray-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-neutral-400"
                    />
                    <span v-if="form.errors.tgl_lahir" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.tgl_lahir }}</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-medium text-gray-700 dark:text-neutral-300">Alamat</label>
                    <input
                        v-model="form.alamat"
                        type="text"
                        placeholder="Alamat"
                        class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 transition focus:border-gray-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:placeholder:text-neutral-500 dark:focus:border-neutral-400"
                    />
                    <span v-if="form.errors.alamat" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.alamat }}</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-medium text-gray-700 dark:text-neutral-300">Pekerjaan</label>
                    <select
                        v-model="form.pekerjaan"
                        class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 transition focus:border-gray-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-neutral-400"
                    >
                        <option value="" disabled>Pilih pekerjaan</option>
                        <option v-for="job in props.options.pekerjaan" :key="job" :value="job">
                            {{ job }}
                        </option>
                    </select>
                    <span v-if="form.errors.pekerjaan" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.pekerjaan }}</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-medium text-gray-700 dark:text-neutral-300">Agama</label>
                    <select
                        v-model="form.agama"
                        class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 transition focus:border-gray-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-neutral-400"
                    >
                        <option value="" disabled>Pilih agama</option>
                        <option v-for="ag in props.options.agama" :key="ag" :value="ag">
                            {{ ag }}
                        </option>
                    </select>
                    <span v-if="form.errors.agama" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.agama }}</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-medium text-gray-700 dark:text-neutral-300">Pendidikan</label>
                    <select
                        v-model="form.pendidikan"
                        class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 transition focus:border-gray-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-neutral-400"
                    >
                        <option value="" disabled>Pilih Pendidikan</option>
                        <option v-for="edu in props.options.pendidikan" :key="edu" :value="edu">
                            {{ edu }}
                        </option>
                    </select>
                    <span v-if="form.errors.pendidikan" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.pendidikan }}</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-medium text-gray-700 dark:text-neutral-300">SHDK</label>
                    <select
                        v-model="form.SHDK"
                        class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 transition focus:border-gray-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-neutral-400"
                    >
                        <option value="" disabled>Pilih SHDK</option>
                        <option v-for="sh in props.options.SHDK" :key="sh" :value="sh">
                            {{ sh }}
                        </option>
                    </select>
                    <span v-if="form.errors.SHDK" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.SHDK }}</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-medium text-gray-700 dark:text-neutral-300">Status</label>
                    <div class="flex flex-col gap-2 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-900 dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100">
                        <label class="flex cursor-pointer items-center gap-2">
                            <input
                                v-model="form.status"
                                type="radio"
                                name="status_pdk"
                                value="1"
                                class="h-4 w-4 accent-gray-900 dark:accent-white"
                            />
                            <span>1 — Aktif / Masih Ada</span>
                        </label>

                        <label class="flex cursor-pointer items-center gap-2">
                            <input
                                v-model="form.status"
                                type="radio"
                                name="status_pdk"
                                value="2"
                                class="h-4 w-4 accent-gray-900 dark:accent-white"
                            />
                            <span>2 — Meninggal / Pindah</span>
                        </label>
                    </div>
                    <span v-if="form.errors.status" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.status }}</span>
                </div>
            </div>

            <div class="mt-5 flex items-center gap-2.5">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-900 disabled:opacity-50 dark:bg-white dark:text-neutral-950 dark:hover:bg-neutral-200"
                >
                    {{ form.processing ? 'Menyimpan...' : 'Update Data' }}
                </button>

                <Link
                    href="/data-penduduk"
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-200 dark:hover:bg-neutral-800"
                >
                    Batal
                </Link>
            </div>
        </form>
    </div>
</template>
