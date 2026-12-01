<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

    type PaginationLink = {
        url: string | null;
        label: string;
        active: boolean;
    };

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

    type PaginatedPdk = {
        data: PdkItem[];
        links: PaginationLink[];
        from?: number | null;
        total?: number;
    };

    const props = defineProps<{
        items: PaginatedPdk;
        filters?: { search?: string };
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

    const search = ref(props.filters?.search ?? '');
    let debounceTimer: ReturnType<typeof setTimeout> | null = null;

    watch(search, (value) => {
        if (debounceTimer) clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            router.get(
                '/data-penduduk',
                { search: value.trim() || undefined },
                {
                    preserveState: true,
                    preserveScroll: true,
                    replace: true,
                },
            );
        }, 250);
    });

    const totalData = computed(() => props.items.total ?? props.items.data.length);

    const statusLabel = (val: string) => {
        if (val === '1') return '1 · Aktif / Masih Ada';
        if (val === '2') return '2 · Meninggal / Pindah';
        return val;
    };

    const itemToDelete = ref<PdkItem | null>(null);
    const isDeleting = ref(false);

    const askDelete = (item: PdkItem) => {
        itemToDelete.value = item;
    };

    const cancelDelete = () => {
        if (isDeleting.value) return;
        itemToDelete.value = null;
    };

    const confirmDelete = () => {
        if (!itemToDelete.value || isDeleting.value) return;

        const target = itemToDelete.value;
        alertMessage.value = null;
        isDeleting.value = true;

        router.delete(`/data-penduduk/${target.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                itemToDelete.value = null;
                if (!page.props.flash?.success) {
                    showAlert('success', `Data penduduk "${target.nama}" berhasil dihapus.`);
                }
            },
            onError: () => {
                showAlert('error', 'Gagal menghapus data penduduk.');
            },
            onFinish: () => {
                isDeleting.value = false;
            },
        });


        };

    const maskAllDigits = (value: string | null | undefined): string => {
    const clean = (value ?? '').trim();
        if (!clean) return '-';
        return '•'.repeat(Math.min(clean.length, 16));
    };

        const detailItem = ref<PdkItem | null>(null);
        const showSensitiveInDetail = ref(true);

        const openDetail = (item: PdkItem) => {
            detailItem.value = item;
            //showSensitiveInDetail.value = true;
            showSensitiveInDetail.value = false; // selalu tertutup saat modal baru dibuka
        };

        const closeDetail = () => {
            detailItem.value = null;
            showSensitiveInDetail.value = false;
        };

</script>

<template>
    <Head title="Data PDK" />

    <div class="flex min-h-screen w-full min-w-0 flex-1 flex-col gap-5 overflow-x-clip bg-gray-100 p-4 text-gray-900 transition-colors duration-200 md:p-6 dark:bg-neutral-950 dark:text-neutral-100">
        <!-- Alert -->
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

        <!-- Bar Pencarian & Tombol Tambah -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex w-full items-center gap-2 sm:flex-1">
                <input
                    v-model="search"
                    type="text"
                    placeholder="Cari NIK, KK, atau Nama..."
                    class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 placeholder-gray-400 transition focus:border-gray-500 focus:outline-none sm:max-w-sm dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-100 dark:placeholder-neutral-500 dark:focus:border-neutral-400"
                />
                <button
                    v-if="search"
                    type="button"
                    @click="search = ''"
                    class="shrink-0 rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs text-gray-700 transition hover:bg-gray-100 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-200 dark:hover:bg-neutral-700"
                >
                    Reset
                </button>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3">
                <!--<span class="text-xs text-gray-500 dark:text-neutral-400">Total: {{ totalData }} data</span>-->
                <Link
                    href="/data-penduduk/create"
                    class="w-full rounded-lg bg-gray-800 px-4 py-2 text-center text-sm font-medium text-white transition hover:bg-gray-900 sm:w-auto dark:bg-white dark:text-neutral-950 dark:hover:bg-neutral-200"
                >
                    + Tambah Data
                </Link>
            </div>
        </div>

        <!-- 1. Tampilan Khusus HP (< 768px): Tabel disembunyikan, hanya Nama + tombol Rincian -->
        <div class="divide-y divide-gray-200 overflow-hidden rounded-xl border border-gray-200 bg-white md:hidden dark:divide-neutral-800/80 dark:border-neutral-800 dark:bg-neutral-900/50">
            <div
                v-for="item in props.items.data"
                :key="`mobile-${item.id}`"
                class="flex items-center justify-between gap-3 px-4 py-3 transition hover:bg-gray-50 dark:hover:bg-neutral-800/40"
            >
                <span class="min-w-0 flex-1 truncate text-sm font-medium text-gray-900 dark:text-white">
                    {{ item.nama }}
                </span>

                <button
                    type="button"
                    @click="openDetail(item)"
                    class="shrink-0 rounded-md border border-sky-600/30 bg-sky-50 px-3 py-1.5 text-xs font-medium text-sky-700 transition hover:bg-sky-100 dark:border-sky-500/40 dark:bg-sky-500/10 dark:text-sky-300 dark:hover:bg-sky-500/20"
                >
                    Rincian
                </button>
            </div>

            <div
                v-if="props.items.data.length === 0"
                class="px-4 py-10 text-center text-sm text-gray-500 dark:text-neutral-400"
            >
                Belum ada data di tabel pdks.
            </div>
        </div>

        <!-- 2. Tampilan Desktop/Tablet (>= 768px): Tabel lengkap -->
        <div class="hidden w-full overflow-x-auto rounded-xl border border-gray-200 bg-white md:block dark:border-neutral-800 dark:bg-neutral-900/50">
            <table class="w-full min-w-1100px border-collapse text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50 text-xs font-semibold tracking-wider text-gray-600 uppercase dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-300">
                        <th class="px-4 py-3.5">nomor</th>
                        <th class="px-4 py-3.5">NIK</th>
                        <th class="px-4 py-3.5">No. KK</th>
                        <th class="px-4 py-3.5">Nama</th>
                        <th class="px-4 py-3.5">L/P</th>
                        <th class="px-4 py-3.5">Tempat, Tgl Lahir</th>
                        <th class="px-4 py-3.5">Alamat</th>
                        <th class="px-4 py-3.5">Pekerjaan</th>
                        <th class="px-4 py-3.5">Agama</th>
                        <th class="px-4 py-3.5">Pendidikan</th>
                        <th class="px-4 py-3.5">SHDK</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="sticky right-0 bg-gray-50 px-4 py-3.5 text-right shadow-[-8px_0_12px_-6px_rgba(0,0,0,0.08)] dark:bg-neutral-950 dark:shadow-[-8px_0_12px_-6px_rgba(0,0,0,0.6)]">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-gray-700 dark:divide-neutral-800/80 dark:text-neutral-200">
                    <tr
                        v-for="(item, index) in props.items.data"
                        :key="`desktop-${item.id}`"
                        class="transition hover:bg-gray-50 dark:hover:bg-neutral-800/40"
                    >
                        <td class="px-4 py-3 font-mono text-xs whitespace-nowrap">{{ (props.items.from ?? 1) + index }}</td>
                        <td class="px-4 py-3 font-mono text-xs tracking-widest whitespace-nowrap text-gray-500 dark:text-neutral-400">
                            {{ maskAllDigits(item.nik) }}
                        </td>
                        <td class="px-4 py-3 font-mono text-xs tracking-widest whitespace-nowrap text-gray-500 dark:text-neutral-400">
                            {{ maskAllDigits(item.kk) }}
                        </td>
                        <td class="px-4 py-3 font-medium whitespace-nowrap text-gray-900 dark:text-white">{{ item.nama }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ item.kelamin }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            {{ item.tempat_lahir }}, {{ item.tgl_lahir }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ item.alamat }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ item.pekerjaan }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ item.agama }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ item.pendidikan }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ item.SHDK }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ statusLabel(item.status) }}</td>
                        <td class="sticky right-0 bg-white px-4 py-3 text-right whitespace-nowrap shadow-[-8px_0_12px_-6px_rgba(0,0,0,0.08)] dark:bg-neutral-900 dark:shadow-[-8px_0_12px_-6px_rgba(0,0,0,0.6)]">
                            <div class="inline-flex items-center gap-2">
                                <button
                                    type="button"
                                    @click="openDetail(item)"
                                    class="rounded-md border border-sky-600/30 bg-sky-50 px-2.5 py-1 text-xs font-medium text-sky-700 transition hover:bg-sky-100 dark:border-sky-500/40 dark:bg-sky-500/10 dark:text-sky-300 dark:hover:bg-sky-500/20"
                                >
                                    Rincian
                                </button>

                                <Link
                                    :href="`/data-penduduk/${item.id}/edit`"
                                    class="rounded-md border border-gray-300 bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-800 transition hover:bg-gray-200 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-100 dark:hover:bg-neutral-700"
                                >
                                    Edit
                                </Link>

                                <button
                                    type="button"
                                    @click="askDelete(item)"
                                    class="rounded-md border border-red-600/30 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 transition hover:bg-red-100 dark:border-red-500/40 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/20"
                                >
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="props.items.data.length === 0">
                        <td colspan="13" class="px-4 py-10 text-center text-sm text-gray-500 dark:text-neutral-400">
                            Belum ada data di tabel pdks.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- 3. Pagination (berlaku untuk HP dan Desktop) -->
        <div class="mt-1 mb-4 flex flex-wrap gap-2">
            <template v-for="(link, idx) in props.items.links" :key="idx">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    class="rounded border px-3 py-1 text-sm transition"
                    :class="link.active
                        ? 'border-gray-800 bg-gray-800 font-semibold text-white dark:border-white dark:bg-white dark:text-neutral-950'
                        : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-100 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-300 dark:hover:bg-neutral-800'"
                    v-html="link.label"
                />
                <span
                    v-else
                    class="rounded border border-gray-200 bg-gray-50 px-3 py-1 text-sm text-gray-400 dark:border-neutral-800 dark:bg-transparent dark:text-neutral-500"
                    v-html="link.label"
                />
            </template>
        </div>

        <!-- Modal Konfirmasi Hapus -->
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="itemToDelete"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-xs"
                @click.self="cancelDelete"
            >
                <div class="w-full max-w-md overflow-hidden rounded-xl border border-gray-200 bg-white p-5 text-left text-gray-900 shadow-xl transition duration-200 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-100">
                    <h3 class="w-full min-w-0 text-base font-semibold whitespace-normal wrap-break-word text-gray-900 dark:text-white">
                        Konfirmasi Hapus Data
                    </h3>

                    <p class="mt-2 w-full min-w-0 text-sm leading-relaxed whitespace-normal wrap-break-word text-gray-600 dark:text-neutral-300">
                        Yakin ingin menghapus data penduduk berikut? Tindakan ini tidak bisa dibatalkan.
                    </p>

                    <div class="mt-3 w-full min-w-0 rounded-lg border border-gray-200 bg-gray-50 px-3.5 py-2.5 text-left text-sm whitespace-normal wrap-break-word dark:border-neutral-800 dark:bg-neutral-950">
                        <div class="font-medium text-gray-900 dark:text-white">{{ itemToDelete.nama }}</div>
                        <div class="mt-0.5 font-mono text-xs text-gray-500 dark:text-neutral-400">NIK: {{ itemToDelete.nik }}</div>
                    </div>

                    <div class="mt-5 flex items-center justify-end gap-2">
                        <button
                            type="button"
                            @click="cancelDelete"
                            :disabled="isDeleting"
                            class="rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-100 disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-200 dark:hover:bg-neutral-700"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            @click="confirmDelete"
                            :disabled="isDeleting"
                            class="rounded-lg border border-red-600/40 bg-red-600 px-3.5 py-2 text-xs font-medium text-white transition hover:bg-red-500 disabled:opacity-50"
                        >
                            {{ isDeleting ? 'Menghapus...' : 'Ya, Hapus' }}
                        </button>
                    </div>
                </div>
            </div>
        </Transition>

        <!-- Modal Detail Data -->
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="detailItem"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-xs"
                @click.self="closeDetail"
            >
                <div class="flex max-h-[calc(100dvh-2rem)] w-full max-w-2xl flex-col overflow-hidden rounded-xl border border-gray-200 bg-white p-4 text-left text-gray-900 shadow-xl transition duration-200 sm:p-5 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-100">
                    <!-- Header (tetap) -->
                    <div class="flex shrink-0 items-start justify-between gap-3 border-b border-gray-200 pb-3 dark:border-neutral-800">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">Rincian Data Penduduk</h3>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-neutral-400">{{ detailItem.nama }}</p>
                        </div>
                        <button
                            type="button"
                            @click="closeDetail"
                            aria-label="Tutup rincian"
                            class="rounded-lg border border-gray-300 bg-gray-100 px-2 py-1 text-xs text-gray-700 transition hover:bg-gray-200 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-300 dark:hover:bg-neutral-700"
                        >
                            ✕
                        </button>
                    </div>

                    <!-- Isi (bisa di-scroll) -->
                    <div class="my-3 grid flex-1 grid-cols-1 gap-2.5 overflow-y-auto pr-1 text-sm sm:grid-cols-2 lg:grid-cols-3">
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-2.5 dark:border-neutral-800 dark:bg-neutral-950">
                            <div class="text-[11px] text-gray-500 dark:text-neutral-400">NIK</div>
                            <div class="mt-0.5 font-mono text-xs font-medium text-gray-900 dark:text-white">
                                {{ showSensitiveInDetail ? detailItem.nik : maskAllDigits(detailItem.nik) }}
                            </div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-2.5 dark:border-neutral-800 dark:bg-neutral-950">
                            <div class="text-[11px] text-gray-500 dark:text-neutral-400">No. KK</div>
                            <div class="mt-0.5 font-mono text-xs font-medium text-gray-900 dark:text-white">
                                {{ showSensitiveInDetail ? detailItem.kk : maskAllDigits(detailItem.kk) }}
                            </div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-2.5 dark:border-neutral-800 dark:bg-neutral-950">
                            <div class="text-[11px] text-gray-500 dark:text-neutral-400">Status</div>
                            <div class="mt-0.5 text-xs text-gray-800 dark:text-neutral-200">{{ statusLabel(detailItem.status) }}</div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-2.5 sm:col-span-2 dark:border-neutral-800 dark:bg-neutral-950">
                            <div class="text-[11px] text-gray-500 dark:text-neutral-400">Nama Lengkap</div>
                            <div class="mt-0.5 text-xs font-medium text-gray-900 dark:text-white">{{ detailItem.nama }}</div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-2.5 dark:border-neutral-800 dark:bg-neutral-950">
                            <div class="text-[11px] text-gray-500 dark:text-neutral-400">Jenis Kelamin</div>
                            <div class="mt-0.5 text-xs text-gray-800 dark:text-neutral-200">{{ detailItem.kelamin }}</div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-2.5 sm:col-span-2 dark:border-neutral-800 dark:bg-neutral-950">
                            <div class="text-[11px] text-gray-500 dark:text-neutral-400">Tempat, Tanggal Lahir</div>
                            <div class="mt-0.5 text-xs text-gray-800 dark:text-neutral-200">{{ detailItem.tempat_lahir }}, {{ detailItem.tgl_lahir }}</div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-2.5 dark:border-neutral-800 dark:bg-neutral-950">
                            <div class="text-[11px] text-gray-500 dark:text-neutral-400">SHDK</div>
                            <div class="mt-0.5 text-xs text-gray-800 dark:text-neutral-200">{{ detailItem.SHDK }}</div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-2.5 sm:col-span-2 lg:col-span-3 dark:border-neutral-800 dark:bg-neutral-950">
                            <div class="text-[11px] text-gray-500 dark:text-neutral-400">Alamat</div>
                            <div class="mt-0.5 text-xs text-gray-800 dark:text-neutral-200">{{ detailItem.alamat }}</div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-2.5 dark:border-neutral-800 dark:bg-neutral-950">
                            <div class="text-[11px] text-gray-500 dark:text-neutral-400">Pekerjaan</div>
                            <div class="mt-0.5 text-xs text-gray-800 dark:text-neutral-200">{{ detailItem.pekerjaan }}</div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-2.5 dark:border-neutral-800 dark:bg-neutral-950">
                            <div class="text-[11px] text-gray-500 dark:text-neutral-400">Agama</div>
                            <div class="mt-0.5 text-xs text-gray-800 dark:text-neutral-200">{{ detailItem.agama }}</div>
                        </div>

                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-2.5 dark:border-neutral-800 dark:bg-neutral-950">
                            <div class="text-[11px] text-gray-500 dark:text-neutral-400">Pendidikan</div>
                            <div class="mt-0.5 text-xs text-gray-800 dark:text-neutral-200">{{ detailItem.pendidikan }}</div>
                        </div>
                    </div>

                    <!-- Footer (tetap) -->
                    <div class="flex shrink-0 flex-wrap items-center justify-between gap-2 border-t border-gray-200 pt-3 dark:border-neutral-800">
                        <button
                            type="button"
                            @click="showSensitiveInDetail = !showSensitiveInDetail"
                            class="rounded-lg border border-gray-300 bg-gray-100 px-3 py-1.5 text-xs text-gray-700 transition hover:bg-gray-200 dark:border-neutral-700 dark:bg-neutral-800/80 dark:text-neutral-300 dark:hover:bg-neutral-700"
                        >
                            {{ showSensitiveInDetail ? 'Samarkan NIK & KK' : 'Tampilkan NIK & KK' }}
                        </button>

                        <div class="flex items-center gap-2">
                            <Link
                                :href="`/data-penduduk/${detailItem.id}/edit`"
                                class="rounded-lg border border-gray-300 bg-gray-100 px-3.5 py-1.5 text-xs font-medium text-gray-800 transition hover:bg-gray-200 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-100 dark:hover:bg-neutral-700"
                            >
                                Edit Data
                            </Link>
                            <button
                                type="button"
                                @click="closeDetail"
                                class="rounded-lg bg-gray-800 px-3.5 py-1.5 text-xs font-medium text-white transition hover:bg-gray-900 dark:bg-white dark:text-neutral-950 dark:hover:bg-neutral-200"
                            >
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </div>
</template>
