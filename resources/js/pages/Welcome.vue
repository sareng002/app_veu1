<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import { dashboard, login, register } from '@/routes'
import AppLogoIcon from '@/components/AppLogoIcon.vue'
import { usePage } from '@inertiajs/vue3'


//====== pencarian dari json =======//

const keyword = ref('')
const loading = ref(false)

    watch(keyword, (value) => {

        if (!value.trim()) {
            loading.value = false
            return
        }

        loading.value = true

        setTimeout(() => {
            loading.value = false
        }, 500)

    })

    const penduduk = [
        {
            nama: 'Ahmad Fauzi',
            nik: '327601******'
        },
        {
            nama: 'Siti Aminah',
            nik: '327602******'
        },
        {
            nama: 'Budi Santoso',
            nik: '327603******'
        },
        {
            nama: 'Dewi Lestari',
            nik: '327604******'
        },
    ]

    const hasilPencarian = computed(() => {
        if (!keyword.value) {
            return penduduk
        }

        return penduduk.filter(item =>
            item.nama.toLowerCase().includes(
                keyword.value.toLowerCase()
            )
        )
    })
//====== ahir pencarian dari json =======//

const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)')

const isDark = ref(mediaQuery.matches)

mediaQuery.addEventListener('change', (e) => {
    isDark.value = e.matches
})

const pageClass = computed(() =>
    isDark.value
        ? 'bg-slate-950 text-slate-100'
        : 'bg-slate-50 text-slate-900'
)

const cardClass = computed(() =>
    isDark.value
        ? 'border-slate-800 bg-slate-900'
        : 'border-slate-200 bg-white'
)

const textMutedClass = computed(() =>
    isDark.value
        ? 'text-slate-400'
        : 'text-slate-600'
)

const buttonSecondaryClass = computed(() =>
    isDark.value
        ? 'border-slate-700 text-slate-200 hover:bg-slate-800'
        : 'border-slate-300 text-slate-700 hover:bg-slate-100'
)

const page = usePage()

const appName = computed(() =>
    page.props.name
)

</script>

<template>
    <Head title="Sistem Data Penduduk" />

    <div

        class="min-h-screen transition-colors duration-300 "
        :class="pageClass">
        <!-- HEADER -->
        <header
            class="sticky top-0 z-50 border-b backdrop-blur bg-linear-to-r from-slate-900 from-35% via-slate-800 via-80% to-slate-600 shadow-gray-700 shadow-2xl"

            :class="cardClass"
        >
            <div
                class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4"
            >
            <div class="flex items-center gap-3">

                <AppLogoIcon class="h-10 w-10 bg-slate-900" />

                <div>
                    <h1 class="text-lg font-bold uppercase">
                        {{ $page.props.appName }}
                    </h1>

                    <p
                        class="text-xs"
                        :class="textMutedClass"
                    >
                        Administrasi Kependudukan

                    </p>
                </div>

            </div>


            </div>
        </header>

        <!-- HERO -->
        <section class="md:mx-auto max-w-7xl px-1 mt-16 md:mb-0 ">
            <div class="flex flex-col md:grid md:grid-cols-2 md:items-start">

                <!-- KIRI -->
                <div>
                    <span
                        class="inline-flex rounded-xl  bg-linear-to-r from-green-950  to-green-700 blue-100  text-sm font-medium text-blue-200 p-2 px-4 mt-6"
                    >
                        Sistem Informasi Kependudukan
                    </span>

                    <h2
                        class="mt-5 text-2xl font-bold leading-tight md:text-4xl"
                    >
                        Kelola Data Penduduk
                        Dengan Mudah dan Terstruktur

                        {{ $page.props.Name }}
                    </h2>

                    <p
                        class="mt-5 text-sm"
                        :class="textMutedClass"
                    >
                        Pencatatan, pencarian, dan pengelolaan
                        data warga dalam satu sistem yang cepat,
                        ringan, dan nyaman digunakan baik di
                        komputer maupun perangkat mobile.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <Link
                            :href="login()"
                            class="rounded-xl bg-blue-600 px-6 py-3 font-medium text-white hover:bg-blue-700"
                        >
                            Masuk Sistem
                        </Link>

                        <Link
                            :href="register()"
                            class="rounded-xl border px-6 py-3 font-medium transition"
                            :class="buttonSecondaryClass"
                        >
                            Daftar Akun
                        </Link>
                    </div>
                </div>

                <!-- KANAN -->
                <div
                    class="w-full rounded-2xl border p-4 shadow-xl mt-4" :class="cardClass"
                >
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="lowercase font-semibold text-shadow-2xs text-shadow-green-400">
                            Preview Sistem demo aplikasi pencarian
                        </h3>

                        <span
                            class="rounded-full bg-green-100 px-2 py-1 text-xs text-green-700"
                        >
                            Online
                        </span>
                    </div>

                    <div
                        class="rounded-xl border p-4 px-4 "
                        :class="cardClass"
                    >
                        <label
                            class="mb-4 block text-sm font-medium"
                        >
                            Cari Penduduk
                        </label>

                        <input
                            v-model="keyword"
                            type="text"
                            placeholder="Coba ketik: Ahmad atau Siti"
                            class="
                                w-full
                                rounded-lg
                                border
                                border-slate-700
                                bg-transparent
                                px-3
                                py-2
                                text-sm
                                outline-none
                                focus:ring-2
                                focus:ring-blue-500
                            "
                        />

                        <div
                            v-if="loading"
                            class="mt-4 flex items-center gap-2 text-sm text-slate-400"
                        >
                            <div
                                class="md:h-4 md:w-4 animate-spin rounded-full border-2 border-slate-500 border-t-transparent"
                            ></div>

                            <span>Mencari data...</span>
                        </div>

    <div class="mt-4">

    <div
        v-if="!keyword"
        class="py-6 text-center text-sm text-slate-400"
    >
        Mulai ketik nama penduduk untuk melihat hasil pencarian.
    </div>

    <template v-else>

        <div
            v-if="hasilPencarian.length === 0"
            class="rounded-lg border border-dashed border-slate-600 p-4 text-center text-sm text-slate-400"
        >
            Data tidak ditemukan
        </div>

        <div class="space-y-3">

            <div
                v-for="item in hasilPencarian"
                :key="item.nik"
                class="rounded-lg p-3"
                :class="isDark ? 'bg-slate-800' : 'bg-slate-100'"
            >
                <div class="font-medium">
                    {{ item.nama }}
                </div>

                <div
                    class="text-sm"
                    :class="textMutedClass"
                >
                    NIK: {{ item.nik }}
                </div>
            </div>

        </div>

    </template>

    </div>

                    </div>
                </div>
            </div>
        </section>
    </div>


<!-- bg-linear-to-r from-slate-700 via-slate-900 to-slate-700 text-white text-sm -->
    <footer class="bg-slate-950 md:border-t">
        <div class="max-w-7xl mx-auto px-4 py-6 ">

            <div class="md:flex flex-col md:flex-row md:items-center md:justify-center gap-4 md:gap-8 text-sm">

                <div class="md:flex items-center gap-2">

                    <!-- WhatsApp -->
                    <div class="flex py-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M19.05 4.91A9.82 9.82 0 0 0 12.04 2c-5.46 0-9.91 4.45-9.91 9.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21c5.46 0 9.91-4.45 9.91-9.91c0-2.65-1.03-5.14-2.9-7.01" />
                        </svg>
                        <span class="md:px-4 px-2 text-xs md:text-sm">1234-567-691-09</span>
                    </div>


                    <!-- Facebook -->
                    <div class="flex py-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95" />
                    </svg>
                    <span class="md:px-4 px-2 text-xs md:text-sm">Facebook</span>
                    </div>

                    <!-- Instagram -->

                    <div class="flex py-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2" />
                        </svg>
                        <span class="md:px-4 px-2 text-xs md:text-sm">Instagram</span>
                    </div>

                    <!-- Alamat -->
                    <div class="flex py-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="10" r="3" />
                                <path d="M12 2a8 8 0 0 0-8 8c0 1.892.402 3.13 1.5 4.5L12 22l6.5-7.5c1.098-1.37 1.5-2.608 1.5-4.5a8 8 0 0 0-8-8" />
                            </g>
                        </svg>
                        <span class="md:px-4 px-2 text-xs md:text-sm">Jl. ABCD No.123</span>
                    </div>
                </div>
            </div>

            <div class="md:text-center ">
                <p class="py-2 text-xs">© 2026 Design by Sutiyoso. All rights reserved.</p>
            </div>

        </div>

    </footer>

</template>

<style scoped>
.search-enter-active,
.search-leave-active {
    transition: all 0.3s ease;
}

.search-enter-from {
    opacity: 0;
    transform: translateY(10px);
}

.search-enter-to {
    opacity: 1;
    transform: translateY(0);
}

.search-leave-from {
    opacity: 1;
}

.search-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}
</style>
