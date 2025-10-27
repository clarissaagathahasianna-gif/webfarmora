<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitur Lapor</title>
    <link rel="stylesheet" href="report_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body> 

    <div id="reportModal" class="modal"> 
        <div class="modal-content">
            
            <div id="step1" class="modal-step">
                <header class="step-header">
                    <h3>Laporkan Produk</h3>
                    <span class="close-button" onclick="closeModal()">&times;</span>
                </header>
                <ul class="report-options">
                    <li onclick="showStep2('Konten mengandung ujaran kebencian / SARA</li>')">Konten mengandung ujaran kebencian / SARA</li></li>
                    <li onclick="showStep2('Informasi menyesatkan / hoaks')">Informasi menyesatkan / hoaks</li>
                    <li onclick="showStep2('Spam atau promosi berlebihan')">Spam atau promosi berlebihan</li>
                    <li onclick="showStep2('Pelanggaran hak cipta / plagiarisme<')">Pelanggaran hak cipta / plagiarisme</li>
                    <li onclick="showStep2('Mengandung kekerasan atau konten tidak pantas')">Mengandung kekerasan atau konten tidak pantas</li>
                    <li onclick="showStep2('Mengandung konten SARA atau kekerasan')">Mengandung konten SARA atau kekerasan</li>
                    <li onclick="showStep2('Komentar menyinggung pengguna lain')">Komentar menyinggung pengguna lain</li>
                    <li onclick="showStep2('Lainnya (harap jelaskan)')">Lainnya (harap jelaskan)</li>
                </ul>
            </div>
            
            <div id="step2" class="modal-step" style="display:none;">
                <header class="step2-header">
                    <button class="back-button" onclick="showStep1()"><i class="fas fa-arrow-left"></i></button>
                    <h3 id="reportTitle">Deskripsi Laporan</h3>
                    <span class="close-button" onclick="closeModal()">&times;</span>
                </header>
                <div class="description-section">
                    <h4>Deskripsi Laporan:</h4>
                    <textarea placeholder="Deskripsikan laporan (berisi 0-250 karakter)" maxlength="250"></textarea>
                    <a href="komunitas.php">
                        <button class="submit-button">Kirim Laporan</button>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('reportModal');
        const step1 = document.getElementById('step1');
        const step2 = document.getElementById('step2');
        const reportTitle = document.getElementById('reportTitle');
        const modalContent = document.querySelector('.modal-content');

        function goBackToChat() {
            window.location.href = "infoproduk.html"; 
        }

        function closeModal() {
            goBackToChat();
        }

        function showStep1() {
            step1.style.display = 'block';
            step2.style.display = 'none';
            modalContent.style.maxWidth = '400px'; 
            // Pastikan scroll kembali ke atas saat kembali ke step 1
            step1.scrollTop = 0; 
        }

        function showStep2(title) {
            reportTitle.textContent = title; 
            step1.style.display = 'none';
            step2.style.display = 'block';
            modalContent.style.maxWidth = '500px'; 
        }
        
        // Atur tampilan awal
        showStep1();

        // Tutup modal jika mengklik di luar area modal, mengarahkan ke halaman chat
        window.onclick = function(event) {
            if (event.target == modal) {
                goBackToChat();
            }
        }
    </script>
</body>
</html>