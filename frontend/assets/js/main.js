/* ==========================================================================
   NCC POLIJE - FRONTEND LOGIC (NO BACKEND YET)
   Menangani interaksi UI, Form Validation, dan Kalkulator Gizi
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    console.log("NCC Frontend System Ready. 🚀");

    initKalkulatorGizi();
    initReservasiUI();
    initChatUI();
});

/* =========================================
   1. FITUR KALKULATOR GIZI PROFESIONAL
   ========================================= */
function initKalkulatorGizi() {
    const btnHitung = document.getElementById('btn-hitung-gizi');
    
    if (btnHitung) {
        btnHitung.addEventListener('click', (e) => {
            e.preventDefault();
            
            // Ambil nilai dari input form (Nanti ID ini kita pasang di HTML)
            const jk = document.getElementById('jk').value;
            const umur = parseInt(document.getElementById('umur').value);
            const berat = parseFloat(document.getElementById('berat').value);
            const tinggi = parseFloat(document.getElementById('tinggi').value);
            const aktivitas = parseFloat(document.getElementById('aktivitas').value);

            // Validasi Input
            if (!jk || isNaN(umur) || isNaN(berat) || isNaN(tinggi) || isNaN(aktivitas)) {
                alert("Mohon isi semua data dengan lengkap dan benar!");
                return;
            }

            // Hitung BMI (Body Mass Index)
            const tinggiMeter = tinggi / 100;
            const bmi = (berat / (tinggiMeter * tinggiMeter)).toFixed(1);
            
            let statusGizi = "";
            if (bmi < 18.5) statusGizi = "Kekurangan Berat Badan";
            else if (bmi >= 18.5 && bmi < 24.9) statusGizi = "Normal (Ideal)";
            else if (bmi >= 25 && bmi < 29.9) statusGizi = "Kelebihan Berat Badan";
            else statusGizi = "Obesitas";

            // Hitung BMR (Basal Metabolic Rate) - Rumus Mifflin-St Jeor
            let bmr = 0;
            if (jk === "L") {
                bmr = (10 * berat) + (6.25 * tinggi) - (5 * umur) + 5;
            } else {
                bmr = (10 * berat) + (6.25 * tinggi) - (5 * umur) - 161;
            }

            // Total Kebutuhan Kalori Harian (TDEE)
            const tdee = Math.round(bmr * aktivitas);

            // Tampilkan Hasil ke UI (Nanti elemen ini kita buat di HTML)
            document.getElementById('hasil-bmi').innerText = bmi;
            document.getElementById('hasil-status').innerText = statusGizi;
            document.getElementById('hasil-kalori').innerText = formatNumber(tdee) + " Kkal/hari";
            
            // Tampilkan box hasil
            document.getElementById('box-hasil-kalkulator').style.display = 'block';
            
            // Scroll otomatis ke hasil
            document.getElementById('box-hasil-kalkulator').scrollIntoView({ behavior: 'smooth' });
        });
    }
}

/* =========================================
   2. FITUR UI RESERVASI (ALA TIKET KAI)
   ========================================= */
function initReservasiUI() {
    // Memilih jam praktik (Tombol akan berubah warna saat diklik)
    const timeSlots = document.querySelectorAll('.time-slot-btn');
    const inputJamTerpilih = document.getElementById('jam_terpilih_input');

    if (timeSlots.length > 0) {
        timeSlots.forEach(slot => {
            slot.addEventListener('click', function() {
                // Hapus class 'active' dari semua tombol jam
                timeSlots.forEach(btn => btn.classList.remove('btn-ncc-primary'));
                timeSlots.forEach(btn => btn.classList.add('btn-ncc-outline'));
                
                // Tambahkan class 'active' ke tombol yang diklik
                this.classList.remove('btn-ncc-outline');
                this.classList.add('btn-ncc-primary');
                
                // Simpan jam ke input hidden untuk dikirim ke backend nanti
                if(inputJamTerpilih) {
                    inputJamTerpilih.value = this.dataset.jam;
                }
            });
        });
    }
}

/* =========================================
   3. FITUR UI CHAT & PREVIEW FOTO
   ========================================= */
function initChatUI() {
    const fileInput = document.getElementById('chat-file-upload');
    const previewContainer = document.getElementById('chat-image-preview');
    const previewImage = document.getElementById('preview-img');

    if (fileInput && previewContainer) {
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Cek apakah file adalah gambar
                if (file.type.match('image.*')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        previewContainer.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                } else {
                    alert("Mohon upload file gambar (JPG/PNG).");
                    this.value = ''; // Reset input
                }
            }
        });
    }
}

/* --- UTILITY FUNCTION --- */
function formatNumber(num) {
    return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
}