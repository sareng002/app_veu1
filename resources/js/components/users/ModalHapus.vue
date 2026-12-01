<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'

interface User {
    id: number
    name: string
    email: string
}

const props = defineProps<{
    user: User | null
}>()

const emit = defineEmits([
    'close',
    'success'
])

const form = useForm({})

const hapusUser = () => {

    if (!props.user) return

    form.delete(`/users/${props.user.id}`, {
        preserveScroll: true,

        onSuccess: () => {

            emit(
                'success',
                'User berhasil dihapus'
            )

            emit('close')
        },
    })
}
</script>

<template>
    <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="user"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-xs"
            @click.self="emit('close')"
        >
            <div
                class="w-full max-w-md rounded-xl border bg-slate-950 p-5 shadow-xl text-xs"
            >
                <h3
                    class="text-lg font-semibold text-red-600"
                >
                    Konfirmasi Hapus User
                </h3>

                <p
                    class="mt-2 text-sm text-gray-600"
                >
                    Yakin ingin menghapus user berikut?
                    Tindakan ini tidak dapat dibatalkan.
                </p>

                <div
                    class="mt-4 rounded-lg border bg-gray-350 p-3"
                >
                    <div class="font-medium">
                        {{ user.name }}
                    </div>

                    <div
                        class="mt-1 text-sm text-gray-500"
                    >
                        {{ user.email }}
                    </div>
                </div>

                <div
                    class="mt-5 flex justify-end gap-2"
                >
                    <button
                        type="button"
                        @click="emit('close')"
                        :disabled="form.processing"
                        class="rounded-lg border px-4 py-2"
                    >
                        Batal
                    </button>

                    <button
                        type="button"
                        @click="hapusUser"
                        :disabled="form.processing"
                        class="rounded-lg bg-red-600 px-4 py-2 text-white"
                    >
                        {{
                            form.processing
                                ? 'Menghapus...'
                                : 'Ya, Hapus'
                        }}
                    </button>
                </div>
            </div>
        </div>
    </Transition>
</template>
