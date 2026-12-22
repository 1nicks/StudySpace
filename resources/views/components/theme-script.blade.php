{{-- Fica no head e fora do Vite para o tema valer antes da primeira pintura. --}}
<script>
    (function () {
        const query = window.matchMedia('(prefers-color-scheme: dark)');

        function applyTheme() {
            const theme = query.matches ? 'dark' : 'light';

            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.setAttribute('data-bs-theme', theme);
        }

        applyTheme();
        query.addEventListener('change', applyTheme);
    })();
</script>
