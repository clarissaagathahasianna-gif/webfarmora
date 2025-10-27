// Scroll horizontal untuk "Jadwal Selesai"
const containerSelesai = document.getElementById('jadwalSelesai');
document.getElementById('scrollLeftSelesai').addEventListener('click', () => {
  containerSelesai.scrollBy({ left: -300, behavior: 'smooth' });
});
document.getElementById('scrollRightSelesai').addEventListener('click', () => {
  containerSelesai.scrollBy({ left: 300, behavior: 'smooth' });
});

// Scroll horizontal untuk "Jadwal Yang Harus Diselesaikan"
const containerHarus = document.getElementById('jadwalHarus');
document.getElementById('scrollLeftHarus').addEventListener('click', () => {
  containerHarus.scrollBy({ left: -300, behavior: 'smooth' });
});
document.getElementById('scrollRightHarus').addEventListener('click', () => {
  containerHarus.scrollBy({ left: 300, behavior: 'smooth' });
});
