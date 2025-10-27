const ctx = document.getElementById('grafikTanaman').getContext('2d');

// Emoticon dari assets/
const emoticonSrc = [
  'assets/1.svg', // 😍
  'assets/2.svg', // 😊
  'assets/3.svg', // 😐
  'assets/4.svg', // 😋
  'assets/5.svg'  // 😣
];

// Inisialisasi Chart.js
const chart = new Chart(ctx, {
  type: 'line',
  data: {
    labels: labelHari,
    datasets: [{
      data: dataNilai,
      borderColor: '#2e6b2e',
      tension: 0.4,
      fill: false,
      pointRadius: 5,
      pointBackgroundColor: '#2e6b2e'
    }]
  },
  options: {
    responsive: false,
    maintainAspectRatio: false,
    scales: {
      y: {
        min: 0,
        max: 100,
        ticks: { stepSize: 20 },
        grid: { color: '#e8eed9' }
      },
      x: {
        grid: { color: '#e8eed9' },
        ticks: { color: '#1f4e1f', font: { weight: 700 } }
      }
    },
    plugins: { legend: { display: false } }
  }
});

// Fungsi menampilkan emoticon di kiri grafik
function tampilkanEmoticon() {
  const emoticonColumn = document.getElementById('emoticonColumn');
  emoticonColumn.innerHTML = '';

  // Buat 5 emoticon sejajar dengan posisi nilai tertentu
  const posisi = [90, 70, 50, 30, 10]; // posisi y
  emoticonSrc.forEach((src, i) => {
    const pixelY = chart.scales.y.getPixelForValue(posisi[i]);
    const img = document.createElement('img');
    img.src = src;
    img.style.top = `${pixelY - 20}px`;
    emoticonColumn.appendChild(img);
  });
}

// Tampilkan setelah grafik dirender
chart.render();
tampilkanEmoticon();
