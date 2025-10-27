document.addEventListener('DOMContentLoaded', () => {
    // --- VARIABEL GLOBAL ---
    const messageBody = document.querySelector('.message-body'); 
    const messageInput = document.getElementById('message-input');
    const sendButton = document.getElementById('send-button');
    const fileUpload = document.getElementById('file-upload');
    const previewContainer = document.getElementById('preview-container');
    const speakerToggle = document.getElementById('speaker-toggle');
    const micToggle = document.getElementById('mic-toggle');
    
    // Variabel state untuk file yang akan dikirim
    let uploadedFile = null; 
    
    // --- DROPDOWN LAPORKAN ---
    const optionsToggle = document.getElementById('options-toggle');
    const optionsDropdown = document.getElementById('options-dropdown');

    if (optionsToggle && optionsDropdown) {
        optionsToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            optionsDropdown.style.display = optionsDropdown.style.display === 'block' ? 'none' : 'block';
        });

        window.addEventListener('click', (e) => {
            if (optionsDropdown.style.display === 'block' && !optionsDropdown.contains(e.target) && e.target !== optionsToggle) {
                optionsDropdown.style.display = 'none';
            }
        });
    }
    
    // --- MODAL TELEPON DAN TIMER ---
    const callToggle = document.getElementById('call-toggle');
    const callModal = document.getElementById('callModal');
    const closeCallModal = document.getElementById('close-call-modal');
    const onCallModal = document.getElementById('onCallModal');
    const btnCallNow = document.querySelector('#callModal .btn-call');
    const endCallButton = document.getElementById('end-call-button');
    const callTimerDisplay = document.getElementById('call-timer');
    
    let callDuration = 0; 
    let timerInterval; 

    // Fungsi untuk memperbarui tampilan waktu (MM:SS)
    const updateTimer = () => {
        callDuration++;
        const minutes = Math.floor(callDuration / 60);
        const seconds = callDuration % 60;
        
        const formattedTime = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        callTimerDisplay.textContent = formattedTime;
    };
    
    if (callToggle && callModal && closeCallModal && onCallModal && btnCallNow && endCallButton) {
        
        // Logika Modal Telepon...
        callToggle.addEventListener('click', () => {
            callModal.style.display = 'flex';
        });
        closeCallModal.addEventListener('click', () => {
            callModal.style.display = 'none';
        });
        btnCallNow.addEventListener('click', (e) => {
            e.preventDefault(); 
            callModal.style.display = 'none'; 
            callDuration = 0;
            callTimerDisplay.textContent = '00:00';
            timerInterval = setInterval(updateTimer, 1000); 
            onCallModal.style.display = 'flex'; 
        });
        endCallButton.addEventListener('click', () => {
            clearInterval(timerInterval); 
            onCallModal.style.display = 'none'; 
        });
        window.addEventListener('click', (e) => {
            if (e.target == callModal || e.target == onCallModal) {
                callModal.style.display = 'none';
                if (e.target == onCallModal && onCallModal.style.display === 'flex') {
                    clearInterval(timerInterval);
                }
                onCallModal.style.display = 'none';
            }
        });
    }


    // --- FUNGSI MULTIMEDIA: PRATINJAU GAMBAR & LOGIKA FILE ---
    
    // Fungsi untuk menghapus pratinjau dan mereset state
    const clearPreview = () => {
        previewContainer.innerHTML = '';
        previewContainer.style.display = 'none';
        uploadedFile = null;
        fileUpload.value = ''; // Reset input file
    };

    const handleFileUpload = (e) => {
        const file = e.target.files[0];
        if (!file) return;
        
        if (!file.type.startsWith('image/')) {
            alert('Hanya file gambar yang diizinkan!');
            e.target.value = '';
            return;
        }

        // 1. Set state file
        const fileUrl = URL.createObjectURL(file);
        uploadedFile = {
            name: file.name,
            url: fileUrl,
            object: file
        };

        // 2. Tampilkan pratinjau container
        previewContainer.innerHTML = ''; 
        previewContainer.style.display = 'block';

        const previewItem = document.createElement('div');
        previewItem.classList.add('preview-item');
        
        // 3. Suntikkan HTML pratinjau
        previewItem.innerHTML = `
            <img src="${fileUrl}" alt="Preview" class="preview-image">
            <div>
                <p class="preview-filename">${file.name}</p>
            </div>
            <button class="remove-preview">&times;</button>
        `;
        
        previewContainer.appendChild(previewItem);
        
        // 4. LAMPIRKAN EVENT LISTENER pada tombol Hapus/Close
        previewItem.querySelector('.remove-preview').addEventListener('click', clearPreview);
    };

    // Event Listener pada input file
    if (fileUpload) {
        fileUpload.addEventListener('change', handleFileUpload);
    }


    // --- FUNGSI KIRIM PESAN FINAL (Mendukung Gambar + Teks) ---
    const sendMessage = () => {
        const messageText = messageInput.value.trim();
        const hasFile = uploadedFile !== null;

        if (messageText === '' && !hasFile) {
            return;
        }

        // 1. Buat elemen pesan baru
        const newMessage = document.createElement('div');
        newMessage.classList.add('message', 'outgoing');

        const contentDiv = document.createElement('div');
        contentDiv.classList.add('message-content');
        
        // Cek jika ada file untuk mengirim pesan multimedia
        if (hasFile) {
            contentDiv.classList.add('multimedia');
            const img = document.createElement('img');
            img.classList.add('message-image');
            img.src = uploadedFile.url;
            img.alt = uploadedFile.name;
            contentDiv.appendChild(img);
        }
        
        // Tambahkan Teks (caption atau pesan tanpa gambar)
        if (messageText !== '') {
            const p = document.createElement('p');
            p.textContent = messageText;
            contentDiv.appendChild(p);
        }

        // Tambahkan Timestamp dan Centang Ganda
        const now = new Date();
        const timeString = `${now.getHours()}:${now.getMinutes().toString().padStart(2, '0')}`;
        const timestamp = document.createElement('span');
        timestamp.classList.add('timestamp');
        timestamp.textContent = timeString;
        
        const checkIcon = document.createElement('i');
        checkIcon.classList.add('fas', 'fa-check-double');

        contentDiv.appendChild(timestamp);
        contentDiv.appendChild(checkIcon);
        newMessage.appendChild(contentDiv);

        // 5. Masukkan ke body chat
        messageBody.appendChild(newMessage);

        // 6. Bersihkan input dan preview
        messageInput.value = '';
        clearPreview(); // Bersihkan preview dan reset state file

        // 7. Scroll ke bawah
        messageBody.scrollTop = messageBody.scrollHeight;
    };

    // Event listeners untuk tombol kirim dan Enter
    if (sendButton && messageInput) {
        sendButton.addEventListener('click', sendMessage);

        messageInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                sendMessage();
            }
        });
    }

    // --- LOGIKA GANTI CHAT (Opsional) ---
    const chatItems = document.querySelectorAll('.chat-item');
    chatItems.forEach(item => {
        item.addEventListener('click', () => {
            chatItems.forEach(i => i.classList.remove('active'));
            item.classList.add('active');
            
            if (optionsDropdown && optionsDropdown.style.display === 'block') {
                 optionsDropdown.style.display = 'none';
            }
        });
    });
    if (callToggle && callModal && closeCallModal && onCallModal && btnCallNow && endCallButton && speakerToggle && micToggle) {
        
        // ... (Logika Membuka/Menutup Modal tetap sama) ...

        // 3. Transisi dari Hubungi -> Panggilan Berlangsung
        btnCallNow.addEventListener('click', (e) => {
            e.preventDefault(); 
            callModal.style.display = 'none'; 
            
            // RESET & START TIMER
            // ... (Logika timer tetap sama) ...
            
            // Atur default status saat panggilan dimulai: Speaker ON (active), Mic OFF (not muted)
            speakerToggle.classList.add('active'); 
            micToggle.classList.remove('muted'); 
            
            // PASTIKAN IKON MIC NORMAL TERPASANG
            micToggle.querySelector('i').className = 'fas fa-microphone';
            
            onCallModal.style.display = 'flex'; 
        });
        
        // ... (Logika Mengakhiri Panggilan tetap sama) ...
        
        // --- LOGIKA BARU: TOGGLE KONTROL PANGGILAN ---
        
        // Toggle Speaker (Hanya ganti class active)
        speakerToggle.addEventListener('click', () => {
            speakerToggle.classList.toggle('active');
        });

        // Toggle Microphone (Ganti class muted DAN ikon)
        micToggle.addEventListener('click', () => {
            micToggle.classList.toggle('muted');
            
            const icon = micToggle.querySelector('i');
            
            if (micToggle.classList.contains('muted')) {
                // Status MUTED: Ganti ikon ke slash (dibisukan)
                icon.className = 'fas fa-microphone-slash';
            } else {
                // Status UNMUTED: Ganti ikon ke microphone normal
                icon.className = 'fas fa-microphone';
            }
        });
    }
    // ... (FUNGSI KIRIM PESAN, UPLOAD, dan GANTI CHAT lainnya) ...
});