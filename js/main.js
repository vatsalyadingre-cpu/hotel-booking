// Navbar scroll effect
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        navbar.style.background = window.scrollY > 50
            ? 'rgba(13,13,13,0.99)'
            : 'rgba(13,13,13,0.95)';
    }
});

// Auto-dismiss alerts
document.querySelectorAll('.alert-custom').forEach(alert => {
    setTimeout(() => {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    }, 4000);
});

// Set min check-out date based on check-in selection
const checkIn = document.getElementById('check_in');
const checkOut = document.getElementById('check_out');
if (checkIn && checkOut) {
    const today = new Date().toISOString().split('T')[0];
    checkIn.min = today;
    checkIn.addEventListener('change', () => {
        const nextDay = new Date(checkIn.value);
        nextDay.setDate(nextDay.getDate() + 1);
        checkOut.min = nextDay.toISOString().split('T')[0];
        if (checkOut.value && checkOut.value <= checkIn.value) {
            checkOut.value = nextDay.toISOString().split('T')[0];
        }
        updateTotal();
    });
    checkOut.addEventListener('change', updateTotal);
}

function updateTotal() {
    const priceEl = document.getElementById('price_per_night');
    const totalEl = document.getElementById('total_price_display');
    if (!checkIn || !checkOut || !priceEl || !totalEl) return;
    if (checkIn.value && checkOut.value) {
        const nights = (new Date(checkOut.value) - new Date(checkIn.value)) / 86400000;
        if (nights > 0) {
            const price = parseFloat(priceEl.value);
            totalEl.textContent = '₹' + (nights * price).toLocaleString('en-IN');
            document.getElementById('nights_display').textContent = nights + ' night' + (nights > 1 ? 's' : '');
        }
    }
}
