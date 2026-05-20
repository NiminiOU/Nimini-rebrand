(function () {
  const storageKey = 'theme';
  const mediaQuery = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

  function getStoredTheme() {
    try {
      return window.localStorage.getItem(storageKey);
    } catch (error) {
      return null;
    }
  }

  function setStoredTheme(theme) {
    try {
      window.localStorage.setItem(storageKey, theme);
    } catch (error) {
      // The visual state still updates when storage is unavailable.
    }
  }

  function getPreferredTheme() {
    const storedTheme = getStoredTheme();

    if (storedTheme === 'dark' || storedTheme === 'light') {
      return storedTheme;
    }

    return mediaQuery && mediaQuery.matches ? 'dark' : 'light';
  }

  function applyTheme(theme) {
    const isDark = theme === 'dark';

    document.documentElement.classList.toggle('dark', isDark);
    document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
  }

  function syncDarkModeToggle() {
    const isDark = document.documentElement.classList.contains('dark');

    document.querySelectorAll('[data-dark-mode-toggle], #darkModeToggle').forEach((toggle) => {
      toggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
    });

    document.querySelectorAll('[data-dark-mode-switch], #toggleSwitch').forEach((toggleSwitch) => {
      toggleSwitch.classList.toggle('is-dark', isDark);
    });

    document.querySelectorAll('[data-dark-mode-sun], #sunIcon').forEach((sunIcon) => {
      sunIcon.classList.toggle('hidden', isDark);
    });

    document.querySelectorAll('[data-dark-mode-moon], #moonIcon').forEach((moonIcon) => {
      moonIcon.classList.toggle('hidden', !isDark);
    });

    document.querySelectorAll('[data-dark-mode-label]').forEach((label) => {
      label.textContent = isDark ? label.dataset.lightText : label.dataset.darkText;
    });
  }

  window.toggleDarkMode = function toggleDarkMode() {
    const nextTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';

    applyTheme(nextTheme);
    setStoredTheme(nextTheme);
    syncDarkModeToggle();
  };

  applyTheme(getPreferredTheme());

  if (mediaQuery) {
    const syncSystemTheme = function () {
      if (!getStoredTheme()) {
        applyTheme(getPreferredTheme());
        syncDarkModeToggle();
      }
    };

    if (mediaQuery.addEventListener) {
      mediaQuery.addEventListener('change', syncSystemTheme);
    } else if (mediaQuery.addListener) {
      mediaQuery.addListener(syncSystemTheme);
    }
  }

  document.addEventListener('DOMContentLoaded', syncDarkModeToggle);
})();
