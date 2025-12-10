import { ref, computed } from 'vue';

const settings = ref(window.appSettings || {});

export function useSettings() {
  const appName = computed(() => settings.value.name || 'SIM-PM');
  const logo = computed(() => settings.value.logo);
  const logoDark = computed(() => settings.value.logoDark);
  const favicon = computed(() => settings.value.favicon);
  const primaryColor = computed(() => settings.value.primaryColor || '#3B82F6');

  const updateSettings = (newSettings) => {
    settings.value = { ...settings.value, ...newSettings };
    window.appSettings = settings.value;
  };

  const refreshSettings = async () => {
    try {
      const response = await fetch('/api/settings/public');
      const data = await response.json();
      if (data.success) {
        updateSettings(data.data);
      }
    } catch (error) {
      console.error('Failed to refresh settings:', error);
    }
  };

  return {
    settings,
    appName,
    logo,
    logoDark,
    favicon,
    primaryColor,
    updateSettings,
    refreshSettings,
  };
}
