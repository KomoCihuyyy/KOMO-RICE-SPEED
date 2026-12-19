document.addEventListener('DOMContentLoaded', function () {
    const metode = document.getElementById('metodePengiriman');
    const alamat = document.getElementById('alamatBox');
    function aturAlamat() {
        if (metode && alamat) alamat.style.display = metode.value === 'antar' ? 'block' : 'none';
    }
    if (metode) { metode.addEventListener('change', aturAlamat); aturAlamat(); }
});
