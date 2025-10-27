<?php
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['email'])) {
    header("Location: masuk.php"); // arahkan ke halaman login
    exit();
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Hijau - Chat</title>
    <link rel="stylesheet" href="chat.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Proza+Libre:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <main>
        <nav class="navbar">
          </nav>
        <section class="chat-container">
            <div class="chat-wrapper">
                
                <div class="chat-sidebar">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search">
                    </div>

                    <div class="chat-list-scroll">
                        <div class="chat-item active">
                            <img src="assets/dadang.svg" alt="Avatar" class="chat-avatar">
                            <div class="chat-info">
                                <h3>Kebun Sayur Pa Dadang</h3>
                                <p>Iya masih ada teh jagung nya, boleh langsung pesan aja</p>
                            </div>
                            <span class="chat-time">10:33</span>
                        </div>
                        
                        <div class="chat-item">
                            <img src="assets/jaya.svg" alt="Avatar" class="chat-avatar">
                            <div class="chat-info">
                                <h3>Kebun Jaya</h3>
                                <p>Terima estimasi pengiriman?</p>
                            </div>
                            <span class="chat-time">18:16</span>
                        </div>
                        <div class="chat-item">
                            <img src="assets/kuningan.svg" alt="Avatar" class="chat-avatar">
                            <div class="chat-info">
                                <h3>Kebun Kuningan</h3>
                                <p>Apakah stok tetap minggu depan?</p>
                            </div>
                            <span class="chat-time">16:02</span>
                        </div>
                    </div>
                </div>

                <div class="chat-area">
                    <div class="chat-header">
                        <img src="assets/dadang.svg" alt="Avatar" class="chat-avatar">
                        <div class="chat-info">
                            <h3>Kebun Sayur Pa Dadang</h3>
                            <p>Online 5 minutes ago</p>
                        </div>
                        <div class="header-icons">
                             <i class="fas fa-phone-alt" id="call-toggle"></i> <i class="fas fa-ellipsis-v" id="options-toggle"></i>
                        </div>
                        
                        <div id="options-dropdown" class="options-dropdown">
                            <a href="Report.php">Laporkan</a>
                        </div>
                    </div>

                    <div class="message-body">
                        <div class="message incoming">
                            <img src="assets/dadang.svg" alt="Avatar" class="message-avatar">
                            <div class="message-content">
                                <p>Halo</p>
                                <span class="timestamp">18:16</span>
                            </div>
                        </div>

                        <div class="date-divider"><span>Hari Ini</span></div>

                        <div class="message outgoing">
                            <div class="message-content">
                                <p>Permisi kak, apakah produk nya masih ada?</p>
                                <span class="timestamp">14:00</span>
                                <i class="fas fa-check-double"></i>
                            </div>
                        </div>
                        
                        <div class="message incoming">
                            <img src="assets/dadang.svg" alt="Avatar" class="message-avatar">
                            <div class="message-content">
                                <p>Iya masih ada teh jagung nya, boleh langsung pesan aja</p>
                                <span class="timestamp">14:01</span>
                            </div>
                        </div>
                    </div>

                    <div class="chat-footer">
                        <div class="input-area">
                            
                            <i class="far fa-smile icon-utility"></i> 
                            
                            <label for="file-upload" class="icon-utility">
                                <i class="fas fa-paperclip"></i>
                            </label>
                            <input type="file" id="file-upload" style="display: none;">

                            <input type="text" id="message-input" placeholder="Kirim Pesan" class="text-input">
                            <button class="send-btn" id="send-button"><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <div id="callModal" class="call-modal">
            <div class="modal-content">
                <span class="close-button" id="close-call-modal">&times;</span>
                <div class="call-details">
                    <i class="fas fa-phone-volume call-icon"></i>
                    <h2>Hubungi Pengelola</h2>
                    <p>Anda akan diarahkan untuk menghubungi pengelola Kebun Sayur Pa Dadang.</p>
                    <div class="contact-info">
                        <p>Nomor Telepon:</p>
                        <h3>+62 812-3456-7890</h3>
                    </div>
                    <a href="tel:+6281234567890" class="btn-call">
                        <i class="fas fa-phone-alt"></i> Telepon Sekarang
                    </a>
                </div>
            </div>
        </div>

        <div id="onCallModal" class="call-modal">
    <div class="modal-content call-active-content">
        <div class="call-details">
            <span class="call-status">Panggilan Berlangsung</span>
            <img src="assets/dadang.svg" alt="Avatar Pengelola" class="calling-avatar">
            <h2>Kebun Sayur Pa Dadang</h2>
            <h3 id="call-timer">00:00</h3> <p class="calling-number">+62 812-3456-7890</p>
        </div>
        
        <div class="call-controls">
            <button class="control-btn" id="speaker-toggle">
                <i class="fas fa-volume-up"></i>
            </button>
            
            <button class="control-btn" id="mic-toggle">
                <i class="fas fa-microphone"></i> 
            </button>
            
            <button class="end-call-btn" id="end-call-button">
                <i class="fas fa-phone-slash"></i> 
            </button>
        </div>
    </div>
</div>
    </main>

    <script src="ChatFarmora.js"></script>
</body>
</html>