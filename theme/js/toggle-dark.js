function syncDarkModeToggle() {
  const html = document.documentElement;
  const toggle = document.getElementById('darkModeToggle');
  const toggleSwitch = document.getElementById('toggleSwitch');
  const sunIcon = document.getElementById('sunIcon');
  const moonIcon = document.getElementById('moonIcon');
  const isDark = html.classList.contains('dark');

  if (toggle) {
    toggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
  }

  if (toggleSwitch) {
    toggleSwitch.classList.toggle('is-dark', isDark);
  }

  if (sunIcon && moonIcon) {
    sunIcon.classList.toggle('hidden', isDark);
    moonIcon.classList.toggle('hidden', !isDark);
  }
}

function toggleDarkMode() {
  const html = document.documentElement;
  const isDark = html.classList.toggle('dark');

  localStorage.theme = isDark ? 'dark' : 'light';
  syncDarkModeToggle();
}

if (
  localStorage.theme === 'dark' ||
  ( ! ( 'theme' in localStorage ) && window.matchMedia( '(prefers-color-scheme: dark)' ).matches )
) {
  document.documentElement.classList.add('dark');
} else {
  document.documentElement.classList.remove('dark');
}

document.addEventListener('DOMContentLoaded', syncDarkModeToggle);
