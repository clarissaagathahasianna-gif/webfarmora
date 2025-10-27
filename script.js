// SCRIPT KOMUNITAS FARMORA
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.post-footer').forEach(footer => {
        const likeBtn = footer.querySelector('.like-btn');
        const likeCount = footer.querySelector('.like-count');
        const commentBtn = footer.querySelector('.comment-btn');
        const reshareBtn = footer.querySelector('.reshare-btn');
        const reshareCount = footer.querySelector('.reshare-count');

        // FUNGSI PEMBERSIH AWAL: Memastikan SEMUA ikon memulai dengan fa-regular dan tanpa 'active'
        const cleanInitialState = (btn) => {
            if (!btn) return;
            btn.classList.remove('fa-solid', 'active');
            btn.classList.add('fa-regular');
        };

        cleanInitialState(likeBtn);
        cleanInitialState(reshareBtn); // PENTING: Mencegah ikon Repost/Retweet tampil solid hijau di awal
        cleanInitialState(commentBtn);

        // Fungsi pembantu untuk mengurus toggle ikon
        const toggleIcon = (btn, willBeActive) => {
            btn.classList.toggle('active');
            if (willBeActive) {
                // Ikon aktif: Solid
                btn.classList.replace('fa-regular', 'fa-solid'); 
            } else {
                // Ikon tidak aktif: Polos
                btn.classList.replace('fa-solid', 'fa-regular'); 
            }
        };
      
        // === LIKE (Polos -> Hijau Penuh) ===
        if (likeBtn) {
            likeBtn.addEventListener('click', () => {
                const willBeActive = !likeBtn.classList.contains('active'); 
                toggleIcon(likeBtn, willBeActive);
                
                if (likeCount) {
                    if (willBeActive) {
                        likeCount.textContent = "1.1Rb"; 
                    } else {
                        likeCount.textContent = "1Rb"; 
                    }
                }
            });
        }


        // === RE-SHARE / RE-TWEET (REPOST) ===
        if (reshareBtn) {
            reshareBtn.addEventListener('click', () => {
                const willBeActive = !reshareBtn.classList.contains('active');
                toggleIcon(reshareBtn, willBeActive);
              
                if (reshareCount) {
                    let currentReshare = parseInt(reshareCount.textContent);
                    if (willBeActive) {
                        if (!isNaN(currentReshare)) reshareCount.textContent = currentReshare + 1;
                    } else {
                        if (!isNaN(currentReshare) && currentReshare > 0) reshareCount.textContent = currentReshare - 1;
                    }
                }
            });
        }


        // === COMMENT (Tampilkan Balasan Komentar) ===
        if (commentBtn) {
            commentBtn.addEventListener('click', () => {
                const postCard = footer.closest('.post-card');
                const commentList = postCard.nextElementSibling;
              
                const willBeActive = !commentBtn.classList.contains('active');
                toggleIcon(commentBtn, willBeActive);

                if (commentList && commentList.classList.contains('comment-list-container')) {
                    commentList.classList.toggle('show'); 
                }
            });
        }
    });
});