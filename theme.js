(function () {
  var STORAGE_KEY = 'szprycha-theme';
  var root = document.documentElement;
  root.classList.add('js');

  function getSavedTheme() {
    try {
      var val = localStorage.getItem(STORAGE_KEY);
      return val === 'light' || val === 'dark' ? val : null;
    } catch (e) {
      return null;
    }
  }

  function saveTheme(theme) {
    try {
      localStorage.setItem(STORAGE_KEY, theme);
    } catch (e) {
      // Ignoruj błędy dostępu do localStorage (np. tryb prywatny)
    }
  }

  function getSystemTheme() {
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      return 'dark';
    }
    return 'light';
  }

  function applyTheme(theme) {
    root.setAttribute('data-theme', theme);
    root.setAttribute('data-bs-theme', theme);
  }

  function updateToggleButton(btn, theme) {
    if (!btn) return;
    // Przełącznik: STAŁA etykieta + aria-pressed (stan). Czytnik ekranu mówi
    // "Tryb ciemny, przycisk przełącznika, wciśnięty/niewciśnięty". Zmiana etykiety
    // razem z aria-pressed dawałaby sprzeczny komunikat.
    btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
    btn.setAttribute('aria-label', 'Tryb ciemny');
    btn.setAttribute('title', 'Tryb ciemny');
  }

  var initialTheme = getSavedTheme() || getSystemTheme();
  applyTheme(initialTheme);

  if (window.matchMedia) {
    var mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
    var onSystemChange = function (e) {
      if (getSavedTheme() === null) {
        var next = e.matches ? 'dark' : 'light';
        applyTheme(next);
        updateToggleButton(document.querySelector('[data-theme-toggle]'), next);
      }
    };
    if (typeof mediaQuery.addEventListener === 'function') {
      mediaQuery.addEventListener('change', onSystemChange);
    } else if (typeof mediaQuery.addListener === 'function') {
      mediaQuery.addListener(onSystemChange);
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    var btn = document.querySelector('[data-theme-toggle]');
    if (!btn) return;

    var current = root.getAttribute('data-theme') || getSystemTheme();
    updateToggleButton(btn, current);

    btn.addEventListener('click', function () {
      var active = root.getAttribute('data-theme') || getSystemTheme();
      var next = active === 'dark' ? 'light' : 'dark';
      applyTheme(next);
      saveTheme(next);
      updateToggleButton(btn, next);
    });
  });
})();