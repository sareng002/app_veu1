<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { ref, watch } from 'vue'

interface User {
    id: number
    name: string
    email: string
    role: string
    aktif: boolean
    email_verified_at: string | null
}

const props = defineProps<{
    user: User | null
}>()

//const emit = defineEmits(['close'])

const form = useForm({
    id: 0,
    name: '',
    email: '',
    role: 'user',
    aktif: true,
    email_verified: false,
})

watch(
    () => props.user,
    (user) => {
        if (user) {
            form.id = user.id
            form.name = user.name
            form.email = user.email
            form.role = user.role
            form.aktif = user.aktif
            form.email_verified = !!user.email_verified_at
        }
    },
    { immediate: true }
)

const submit = () => {
    form.put(`/users/${form.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            //alert('Update berhasil')
            emit('success', 'User berhasil diperbarui')
            emit('close')
        },
    })
}

const emit = defineEmits([
    'close',
    'success'
])


</script>

<template>
    <div
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
    >
        <div class="w-full max-w-lg rounded-lg bg-slate-950 bor p-6">

            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-bold">
                    Edit User
                </h2>

                <button
                    @click="emit('close')"
                    class="text-red-500"
                >
                    ✕
                </button>
            </div>

            <form @submit.prevent="submit">

                <div class="space-y-4">

                    <input
                        v-model="form.name"
                        type="text"
                        placeholder="Nama"
                        class="w-full rounded border px-3 py-2"
                    >

                    <input
                        v-model="form.email"
                        type="email"
                        placeholder="Email"
                        class="w-full rounded border px-3 py-2"
                    >

                    <select
                        v-model="form.role"
                        class="w-full text-xs  rounded border px-3 py-2 text-gray-100 "
                    >
                        <option class="bg-slate-900 rounded-b-4xl" value="Super Admin">
                            super_admin
                        </option>

                        <option class="bg-slate-900 rounded-b-4xl" value="admin">
                            Admin
                        </option>

                        <option class="bg-slate-900 rounded-b-4xl" value="user">
                            User
                        </option>
                    </select>

                    <div class="flex items-center gap-2 border p-2 border-slate-500">
                        <input
                            v-model="form.aktif"
                            type="checkbox"
                        >
                        <span>User Aktif</span>
                    </div>
                    <div class="flex items-center gap-2 border p-2 border-slate-500">
                        <input
                            v-model="form.email_verified"
                            type="checkbox"
                        >
                        <span>Email Sudah Diverifikasi</span>
                    </div>

                </div>

                <div class="mt-6 flex justify-end gap-2 text-xs">

                    <button
                        type="button"
                        @click="emit('close')"
                        class="hover:rounded  p-2 hover:bg-yellow-500 hover:text-gray-900 "
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="rounded hover:bg-blue-600 p-2 text-white"
                    >
                        Update
                    </button>

                </div>

            </form>

        </div>
    </div>
</template>
