<script setup lang="ts">
import { computed } from 'vue';

export type BarChartItem = {
    label: string;
    total: number;
    percent: number;
};

const props = defineProps<{
    items: BarChartItem[];
    title?: string;
}>();

const palette = [
    '#22d3ee',
    '#0ea5e9',
    '#2563eb',
    '#facc15',
    '#f97316',
    '#881337',
    '#ef4444',
    '#4ade80',
    '#6366f1',
    '#e879f9',
];

const maxPercent = computed(() => {
    const highest = Math.max(0, ...props.items.map((i) => i.percent));
    return Math.max(10, Math.ceil(highest / 5) * 5);
});

const svgWidth = computed(() => Math.max(520, props.items.length * 76 + 70));
const svgHeight = 260;
const plotTop = 28;
const plotBottom = 205;
const plotHeight = plotBottom - plotTop;
const plotLeft = 44;

const gridTicks = computed(() => {
    const step = maxPercent.value / 4;
    return [0, 1, 2, 3, 4].map((idx) => {
        const val = Math.round(step * idx);
        const y = plotBottom - (val / maxPercent.value) * plotHeight;
        return { val, y };
    });
});
</script>

<template>
    <div class="w-full min-w-0 overflow-hidden rounded-xl border border-gray-200 bg-white p-4 text-gray-900 shadow-2xs transition-colors duration-200 md:p-5 dark:border-neutral-800 dark:bg-neutral-900/70 dark:text-neutral-100">
        <div class="mb-3 flex items-center justify-between gap-2">
            <h3 class="truncate text-sm font-semibold text-gray-900 dark:text-white">
                {{ props.title ?? 'Grafik Distribusi Penduduk' }}
            </h3>
            <span class="shrink-0 text-xs text-gray-500 dark:text-neutral-400">
                Persentase dari total data
            </span>
        </div>

        <div
            v-if="props.items.length === 0"
            class="py-8 text-center text-sm text-gray-500 dark:text-neutral-400"
        >
            Belum ada data untuk ditampilkan pada grafik.
        </div>

        <div v-else class="w-full min-w-0 overflow-x-auto">
            <svg
                :viewBox="`0 0 ${svgWidth} ${svgHeight}`"
                class="block h-64 w-full max-w-full select-none"
                preserveAspectRatio="none"
                role="img"
                :aria-label="props.title ?? 'Bar Chart'"
            >
                <g v-for="tick in gridTicks" :key="tick.val">
                    <line
                        :x1="plotLeft"
                        :y1="tick.y"
                        :x2="svgWidth - 16"
                        :y2="tick.y"
                        class="stroke-gray-200 dark:stroke-neutral-800"
                        stroke-width="1"
                    />
                    <text
                        :x="plotLeft - 8"
                        :y="tick.y + 4"
                        text-anchor="end"
                        class="fill-gray-500 text-[11px] dark:fill-neutral-400"
                    >
                        {{ tick.val }}%
                    </text>
                </g>

                <g v-for="(item, index) in props.items" :key="item.label">
                    <rect
                        :x="plotLeft + 16 + index * 74"
                        :y="plotBottom - (item.percent / maxPercent) * plotHeight"
                        width="40"
                        :height="Math.max(4, (item.percent / maxPercent) * plotHeight)"
                        rx="4"
                        :fill="palette[index % palette.length]"
                    />
                    <text
                        :x="plotLeft + 36 + index * 74"
                        :y="plotBottom - (item.percent / maxPercent) * plotHeight - 6"
                        text-anchor="middle"
                        class="fill-gray-800 text-[11px] font-medium dark:fill-neutral-200"
                    >
                        {{ item.percent }}%
                    </text>
                    <text
                        :x="plotLeft + 36 + index * 74"
                        :y="plotBottom + 18"
                        text-anchor="middle"
                        class="fill-gray-700 text-[11px] dark:fill-neutral-300"
                    >
                        {{ item.label.length > 10 ? `${item.label.slice(0, 10)}…` : item.label }}
                    </text>
                    <text
                        :x="plotLeft + 36 + index * 74"
                        :y="plotBottom + 33"
                        text-anchor="middle"
                        class="fill-gray-500 text-[10px] dark:fill-neutral-500"
                    >
                        ({{ item.total }})
                    </text>
                </g>
            </svg>
        </div>
    </div>
</template>
