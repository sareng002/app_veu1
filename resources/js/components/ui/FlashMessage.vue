<script setup lang="ts">
import { ref, watch } from 'vue'

const props = defineProps<{
    message: string
}>()

const show = ref(false)

watch(
    () => props.message,
    (value) => {
        if (value) {
            show.value = true

            setTimeout(() => {
                show.value = false
            }, 5000)
        }
    },
    { immediate: true }
)
</script>

<template>
    <Transition
        enter-active-class="transition duration-300"
        enter-from-class="opacity-0 -translate-y-2"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition duration-300"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 -translate-y-2"
    >
        <div
            v-if="show && message"
            class="mb-4 text-xs flex items-center justify-between rounded-lg border-l-4 border-green-600 bg-green-500 p-2 text-white shadow"
        >
            <div class="flex items-center gap-2">
                <span>✅</span>
                <span>{{ message }}</span>
            </div>

            <button
                type="button"
                @click="show = false"
                class="rounded px-2 py-1 hover:bg-green-600"
            >
                ✕
            </button>
        </div>
    </Transition>
</template>
