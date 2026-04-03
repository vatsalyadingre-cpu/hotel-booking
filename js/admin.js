// Auto-dismiss alerts
document.querySelectorAll('.alert-success-custom, .alert-error-custom').forEach(alert => {
    setTimeout(() => {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    }, 4000);
});
