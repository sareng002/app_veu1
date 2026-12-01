<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'

const emit = defineEmits(['close'])

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'user',
    aktif: true,
    email_verified: false,
})

const submit = () => {
    form.post('/users', {
        preserveScroll: true,

        onSuccess: () => {
            form.reset()
            emit('close')
        },
    })
}

const openModal = () => {
    form.reset()
    form.clearErrors()

}

onSuccess: () => {
    form.reset()
    emit('close')
}

</script>

<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center  text-xs md:text-sm">
        <div class="w-full md:max-w-80 max-w-lg rounded-xl bg-gray-950 p-6 shadow-xs shadow-indigo-600 borders md:border-gray-100">

            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-xl font-bold">
                    Tambah User
                </h2>

                <button
                    @click="emit('close')"
                    class="text-gray-500 hover:text-red-600"
                >
                    ✕
                </button>
            </div>

            <form @submit.prevent="submit" autocomplete="off">

                <div class="space-y-4">

                    <div>
                        <label class="mb-1 block">
                            Nama
                        </label>

                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full rounded-lg border px-3 py-2"
                        >

                        <div
                            v-if="form.errors.name"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.name }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block">
                            Email
                        </label>

                        <input
                            v-model="form.email"
                            type="email"
                            name="create_user_email"
                            autocomplete="off"
                            class="w-full rounded-lg border px-3 py-2 "
                        >

                        <div
                            v-if="form.errors.email"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.email }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block">
                            Password
                        </label>

                        <input
                            v-model="form.password"
                            type="password"
                            name="create_user_password"
                            autocomplete="new-password"
                            class="w-full rounded-lg border px-3 py-2"
                        >

                        <div
                            v-if="form.errors.password"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ form.errors.password }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block">
                            Role
                        </label>

                        <select
                            v-model="form.role"
                            class="w-full rounded-lg border px-3 py-2 bg-slate-900"
                        >
                            <option value="super_admin">
                                super_admin
                            </option>

                            <option value="admin">
                                admin
                            </option>

                            <option value="user">
                                User
                            </option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <input
                            id="email_verified"
                            v-model="form.email_verified"
                            type="checkbox"
                        >

                        <label for="email_verified">
                            Email sudah diverifikasi
                        </label>
                    </div>

                    <div class="flex items-center gap-2">

                        <input
                            id="aktif"
                            v-model="form.aktif"
                            type="checkbox"
                        >

                        <label for="aktif">
                            Aktif
                        </label>

                    </div>

                </div>

                <div class="mt-6 flex justify-end gap-2 text-xs">
                    <button
                        type="button"
                        @click="emit('close')"
                        class="rounded-lg border px-4 py-2"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-green-600 px-4 py-2 text-white"
                    >
                        {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                </div>

            </form>



        </div>
    </div>
</template>
