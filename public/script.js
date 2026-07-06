// Fungsi membuka modal
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

// Fungsi menutup modal
function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Menutup modal jika pengguna mengklik area luar kotak modal
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.style.display = 'none';
    }
}
// Fungsi khusus untuk membuka modal edit dan menyuntikkan data lama ke form
function openEditModal(title, location, price_range, description) {
    // Masukkan data ke masing-masing elemen ID input di dalam modal edit
    document.getElementById('edit-title').value = title;
    document.getElementById('edit-location').value = location;
    document.getElementById('edit-price_range').value = price_range;
    document.getElementById('edit-description').value = description;
    
    // Panggil fungsi openModal umum yang sudah kita buat di tahap 18
    openModal('editdestinasimodal');
}