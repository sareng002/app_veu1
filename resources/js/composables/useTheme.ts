import { computed } from 'vue'
import { useAppearance } from '@/composables/useAppearance'

export type ThemeMode = 'dark' | 'light'

export const useTheme = () => {
    const { resolvedAppearance, updateAppearance } = useAppearance()

    const theme = computed<ThemeMode>(() =>
        resolvedAppearance.value === 'dark'
            ? 'dark'
            : 'light'
    )

    const setTheme = (mode: ThemeMode) => {
        updateAppearance(mode)
    }

    const toggleTheme = () => {
        updateAppearance(
            theme.value === 'dark'
                ? 'light'
                : 'dark'
        )
    }

    return {
        theme,
        setTheme,
        toggleTheme,
    }
}
