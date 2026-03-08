// SGK Souvenir – Global Scripts
document.addEventListener("DOMContentLoaded", () => {
    // Auto-hide flash messages
    document.querySelectorAll('.flash, .flash-success, .flash-error').forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity 0.5s ease';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        }, 5000);
    });

    // Confirm single delete
    document.querySelectorAll('form[action="delete.php"]').forEach(form => {
        form.addEventListener('submit', e => {
            if(!confirm('Supprimer ce fichier définitivement ?')) e.preventDefault();
        });
    });
});
