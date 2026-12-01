<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3'
//import { usePage } from '@inertiajs/vue3'
import { ref,watch  } from 'vue'
import ModalTambah from '@/components/users/ModalTambah.vue'
import ModalEdit from '@/components/users/ModalEdit.vue'
import FlashMessage from '@/components/ui/FlashMessage.vue'
import ModalHapus from '@/components/users/ModalHapus.vue'

interface User {
    id: number
    name: string
    email: string
    email_verified_at: string | null
    role: string
    aktif: boolean
    created_at: string
    updated_at: string
}

const props = defineProps<{
    users: User[]
}>()

type UserForm = {
    name: string
    email: string
    password: string
}

const showTambah = ref(false)

const simpanUser = (data: UserForm) => {
    console.log(data)

    showTambah.value = false
}

//const page = usePage()
const page = usePage<any>()

const showEdit = ref(false)

const selectedUser = ref<User | null>(null)

const editUser = (user: User) => {
    selectedUser.value = user
    showEdit.value = true
}

const flashMessage = ref('')
const tampilkanPesan = (pesan: string) => {
    flashMessage.value = ''

    setTimeout(() => {
        flashMessage.value = pesan
    }, 50)
}

const showHapus = ref(false)

const selectedUserDelete = ref<User | null>(null)
const hapusUser = (user: User) => {

    selectedUserDelete.value = user

    showHapus.value = true
}

</script>

<template>
    <Head title="Data Users" />
        <!--flesh message-->

        <div class="px-8 py-4">
            <div class="">
                <p class="uppercase ">table user</p>
                <!---tombol pangil modal-->
                <div class="text-xs">
                    <button
                        @click="showTambah = true"
                        class="rounded bg-green-600 p-2 text-white mt-2 mb-2"
                    >
                        Tambah User
                    </button>
                    <ModalTambah
                        v-if="showTambah"
                        @close="showTambah = false"
                        @save="simpanUser"
                    />
                </div>

            <FlashMessage
                :message="flashMessage"
            />

            <table class="border border-gray-200 mt-2">
                <thead>
                    <tr>
                        <th class="px-4 py-2 border border-gray-200 text-sm font-semibold uppercase text-center">
                            nomor
                        </th>
                        <th class="px-4 py-2 border border-gray-200 text-sm font-semibold uppercase text-center">
                            nama
                        </th>
                        <th class="px-4 py-2 border border-gray-200 text-sm font-semibold uppercase text-center">
                            email
                        </th>
                        <th class="px-4 py-2 border border-gray-200 text-sm font-semibold uppercase text-center">
                            Hak Akses
                        </th>
                        <th class="px-4 py-2 border border-gray-200 text-sm font-semibold uppercase text-center">
                            aktif
                        </th>
                        <th class="px-4 py-2 border border-gray-200 text-sm font-semibold uppercase text-center">
                            email verified at
                        </th>
                        <th class="px-4 py-2 border border-gray-200 text-sm font-semibold uppercase text-center">
                            Edit
                        </th>
                    </tr>
                </thead>
            <tbody>
                <tr  v-for="(user,index) in props.users" :key="user.id">
                    <td class="px-4 py-2 border border-gray-200 md:text-sm text-xs">
                        {{ index + 1 }}
                    </td>
                    <td class="px-4 py-2 border border-gray-200 md:text-sm text-xs">
                        {{ user.name }}
                    </td>
                    <td class="px-4 py-2 border border-gray-200 md:text-sm text-xs">
                        {{ user.email }}
                    </td>
                    <td class="px-4 py-2 border border-gray-200 md:text-sm text-xs">
                        {{ user.role }}
                    </td>
                    <td class="px-4 py-2 border border-gray-200 md:text-sm text-xs">
                        {{ user.aktif ? 'Aktif' : 'Nonaktif' }}
                    </td>
                    <td class="px-4 py-2 border border-gray-200 md:text-sm text-xs">
                        {{ user.email_verified_at ? 'Terverifikasi' : 'Belum' }}
                    </td>
                    <td class="px-4 py-2 border border-gray-200 md:text-sm text-xs">
                        <div class="flex gap-4 justify-between">
                            <button
                            @click="editUser(user)"
                            class="rounded bg-blue-600 px-3 py-1 text-white text-xs"
                        >
                            Edit
                        </button>

                        <button
                            @click="hapusUser(user)"
                            class="rounded bg-red-600 px-3 py-1 text-white text-xs"
                        >
                            Hapus
                        </button>
                        </div>

                    </td>

                </tr>
            </tbody>
            </table>
        </div>

        <ModalEdit
            v-if="showEdit"
            :user="selectedUser"
            @close="showEdit = false"
            @success="tampilkanPesan"
        />

        <ModalHapus
            v-if="showHapus"
            :user="selectedUserDelete"
            @close="showHapus = false"
            @success="tampilkanPesan"
        />


        </div>
</template>
