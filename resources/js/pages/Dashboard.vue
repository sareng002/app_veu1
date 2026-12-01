<script setup lang="ts">
import { App, Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import BarChart, { type BarChartItem } from '@/components/BarChart.vue';
import Layout from '@/layouts/settings/Layout.vue';

type CriteriaOption = {
    value: string;
    label: string;
};

const props = defineProps<{
    charts?: Record<string, BarChartItem[]>;
    criteriaOptions?: CriteriaOption[];
    criteriaTitles?: Record<string, string>;
    summary?: {
        totalPenduduk: number;
        totalKk: number;
        totalAktif: number;
    };
}>();

const selectedCriteria = ref<string>(props.criteriaOptions?.[0]?.value ?? 'pekerjaan');

const activeChartItems = computed<BarChartItem[]>(() => {
    return props.charts?.[selectedCriteria.value] ?? [];
});

const activeChartTitle = computed<string>(() => {
    return props.criteriaTitles?.[selectedCriteria.value] ?? 'Grafik Distribusi Penduduk';
});
</script>

<template>

    <Head title="Dashboard" />


    <div class="flex h-full w-full min-w-0 flex-1 flex-col gap-4 rounded-xl p-4">
        <!-- 3 Kartu Atas -->
        <div class="grid w-full min-w-0 grid-cols-1 gap-4 md:grid-cols-3">
            <div class="min-w-0 rounded-xl border border-gray-200 bg-white p-4 text-gray-900 shadow-2xs dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-100">
                <div class="truncate text-xs font-medium text-gray-500 dark:text-neutral-400">
                    Total Penduduk
                </div>
                <div class="mt-1 truncate text-2xl font-semibold text-gray-900 dark:text-white">
                    {{ summary?.totalPenduduk ?? 0 }}
                </div>
            </div>

            <div class="min-w-0 rounded-xl border border-gray-200 bg-white p-4 text-gray-900 shadow-2xs dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-100">
                <div class="truncate text-xs font-medium text-gray-500 dark:text-neutral-400">
                    Total Kepala Keluarga (KK)
                </div>
                <div class="mt-1 truncate text-2xl font-semibold text-gray-900 dark:text-white">
                    {{ summary?.totalKk ?? 0 }}
                </div>
            </div>

            <div class="min-w-0 rounded-xl border border-gray-200 bg-white p-4 text-gray-900 shadow-2xs dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-100">
                <div class="truncate text-xs font-medium text-gray-500 dark:text-neutral-400">
                    Penduduk Aktif
                </div>
                <div class="mt-1 truncate text-2xl font-semibold text-gray-900 dark:text-white">
                    {{ summary?.totalAktif ?? 0 }}
                </div>
            </div>
        </div>

        <!-- Baris Kontrol Dropdown Kriteria -->
        <div class="flex w-full min-w-0 flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3 text-gray-900 shadow-2xs dark:border-neutral-800 dark:bg-neutral-900/70 dark:text-neutral-100">
            <span class="text-sm font-medium text-gray-800 dark:text-neutral-200">
                Kriteria Grafik
            </span>

            <select
                v-model="selectedCriteria"
                aria-label="Pilih kriteria grafik"
                class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-1.5 text-sm text-gray-900 transition focus:border-gray-500 focus:outline-none dark:border-neutral-700 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-neutral-400"
            >
                <option
                    v-for="opt in props.criteriaOptions ?? []"
                    :key="opt.value"
                    :value="opt.value"
                >
                    {{ opt.label }}
                </option>
            </select>
        </div>

        <!-- Area Lebar Bawah untuk Bar Chart -->
        <div class="w-full min-w-0 flex-1">
            <BarChart
                :items="activeChartItems"
                :title="activeChartTitle"
            />
        </div>
    </div>
</template>
