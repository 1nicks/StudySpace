{{-- Fica no head e fora do Vite para a sidebar já aparecer aberta ou recolhida na primeira pintura. --}}
<script>
    try {
        if (localStorage.getItem('studyspace:sidebar') === 'collapsed') {
            document.documentElement.setAttribute('data-sidebar', 'collapsed');
        }
    } catch (error) {
        // Sem acesso ao armazenamento do navegador, a sidebar começa aberta.
    }
</script>
