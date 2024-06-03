function toggleDarkMode() {
    const html = document.documentElement;
    const toggleSwitch = document.getElementById('toggleSwitch');
    const sunIcon = document.getElementById('sunIcon');
    const moonIcon = document.getElementById('moonIcon');
  
    if (html.classList.contains('dark')) {
        html.classList.remove('dark');
        localStorage.theme = 'light';
        toggleSwitch.classList.remove('dark:translate-x-16');
        toggleSwitch.classList.remove('border-must');
        toggleSwitch.classList.add('border-valge');
        sunIcon.style.display = 'block'; // Show sun icon
        moonIcon.style.display = 'none';  // Hide moon icon
    } else {
        html.classList.add('dark');
        localStorage.theme = 'dark';
        toggleSwitch.classList.add('dark:translate-x-16');
        sunIcon.style.display = 'none';   // Hide sun icon
        moonIcon.style.display = 'block'; // Show moon icon
    }
  }
  
  // Check localStorage or prefers-color-scheme to set dark mode
  if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    document.documentElement.classList.add('dark');
  } else {
    document.documentElement.classList.remove('dark');
  }
  
