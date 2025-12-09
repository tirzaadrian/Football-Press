// ============================================
// 🏆 FOOTBALL PRESS - IMPLEMENTASI LENGKAP
// ============================================

// 🌟 1. POPUP BOXES (2 JENIS)
// 🌟 2. EVENTS (3+ EVENTS BARU) 
// 🌟 3. WEB STORAGE
// 🌟 4. ASYNCHRONOUS & PROMISE
// 🌟 5. FETCH API

// ============================================
// 🧩 INISIALISASI VARIABEL
// ============================================

const searchBtn = document.getElementById("searchBtn");
const searchInput = document.getElementById("searchInput");
const toggleTheme = document.getElementById("toggleTheme");
const toast = document.getElementById("toast");
const customModal = document.getElementById("customModal");
const modalConfirm = document.getElementById("modalConfirm");
const modalCancel = document.getElementById("modalCancel");
const logoutBtn = document.getElementById("logoutBtn");
const aboutBtn = document.getElementById("aboutBtn");
const keyboardHint = document.getElementById("keyboardHint");

// ============================================
// 🪟 POPUP BOXES (2 JENIS)
// ============================================

// 🪟 POPUP 1: Custom Modal Confirm
function showCustomConfirm(title, message) {
    return new Promise((resolve) => {
        document.getElementById("modalTitle").textContent = title;
        document.getElementById("modalMessage").textContent = message;
        customModal.style.display = "flex";

        const confirmHandler = () => {
            cleanup();
            resolve(true);
        };

        const cancelHandler = () => {
            cleanup();
            resolve(false);
        };

        const cleanup = () => {
            modalConfirm.removeEventListener("click", confirmHandler);
            modalCancel.removeEventListener("click", cancelHandler);
            customModal.style.display = "none";
        };

        modalConfirm.addEventListener("click", confirmHandler);
        modalCancel.addEventListener("click", cancelHandler);
    });
}

// 🪟 POPUP 2: Native Prompt + Custom Toast
function showFeedbackPrompt() {
    const feedback = prompt("💬 Berikan masukan untuk Football Press:", "");
    
    if (feedback !== null) {
        if (feedback.trim() !== "") {
            showToast("Terima kasih atas masukan Anda!", "success");
            saveToStorage("userFeedback", {
                feedback: feedback,
                timestamp: new Date().toISOString()
            });
        } else {
            showToast("Masukan tidak boleh kosong!", "warning");
        }
    }
}

// ============================================
// 🎯 EVENTS (3+ EVENTS BARU)
// ============================================

// 🎯 EVENT 1: Double Click pada Card (Detail View)
const cards = document.querySelectorAll(".card");
cards.forEach(card => {
    card.addEventListener("dblclick", function() {
        const cardTitle = this.querySelector("h2")?.textContent || "Item";
        showToast(`Membuka detail: ${cardTitle}`, "info");
        
        // Simulasi loading data detail
        simulateDataLoad(cardTitle);
    });
});

// 🎯 EVENT 2: Context Menu (Right Click) pada Pemain
const players = document.querySelectorAll(".player");
players.forEach(player => {
    player.addEventListener("contextmenu", function(e) {
        e.preventDefault();
        const playerName = this.querySelector("p:last-child")?.textContent || "Pemain";
        showToast(`Menu konteks untuk: ${playerName}`, "info");
        showCustomContextMenu(e, playerName);
    });
});

// 🎯 EVENT 3: Keyboard Shortcuts
document.addEventListener("keydown", function(e) {
    // Ctrl + S untuk search focus
    if (e.ctrlKey && e.key === "s") {
        e.preventDefault();
        searchInput.focus();
        showToast("Fokus pencarian (Ctrl+S)", "info");
    }
    
    // Ctrl + D untuk toggle dark mode
    if (e.ctrlKey && e.key === "d") {
        e.preventDefault();
        toggleTheme.click();
    }
    
    // Escape untuk clear search
    if (e.key === "Escape") {
        if (searchInput.value) {
            searchInput.value = "";
            showToast("Pencarian dibersihkan", "info");
        }
        searchInput.blur();
    }
    
    // F1 untuk bantuan
    if (e.key === "F1") {
        e.preventDefault();
        showToast("⌨️ Shortcuts: Ctrl+S (Search) | Ctrl+D (Theme) | Esc (Clear)", "info");
    }
});

// 🎯 EVENT 4: Match Click untuk Statistik Detail
const matches = document.querySelectorAll(".match");
matches.forEach(match => {
    match.addEventListener("click", function() {
        const teams = Array.from(this.querySelectorAll(".team p"))
            .map(p => p.textContent)
            .join(" vs ");
        showToast(`Loading statistik: ${teams}`, "info");
        
        // Simulasi fetch data pertandingan
        fetchMatchStats(teams);
    });
});

// 🎯 EVENT 5: Hover Effects dengan Animasi
players.forEach((p) => {
    p.addEventListener("mouseenter", () => {
        p.style.transform = "scale(1.02)";
        p.style.boxShadow = "0 4px 12px rgba(0,0,0,0.15)";
    });

    p.addEventListener("mouseleave", () => {
        p.style.transform = "scale(1)";
        p.style.boxShadow = "none";
    });
});

// ============================================
// 💾 WEB STORAGE IMPLEMENTATION
// ============================================

// Fungsi helper untuk Web Storage
function saveToStorage(key, data) {
    try {
        const existingData = JSON.parse(localStorage.getItem(key)) || [];
        if (Array.isArray(existingData)) {
            existingData.push(data);
            localStorage.setItem(key, JSON.stringify(existingData));
        } else {
            localStorage.setItem(key, JSON.stringify([data]));
        }
        return true;
    } catch (error) {
        console.error("Error saving to storage:", error);
        return false;
    }
}

function getFromStorage(key) {
    try {
        return JSON.parse(localStorage.getItem(key)) || [];
    } catch (error) {
        console.error("Error reading from storage:", error);
        return [];
    }
}

// Simpan riwayat pencarian
function saveSearchHistory(query) {
    saveToStorage("searchHistory", {
        query: query,
        timestamp: new Date().toISOString()
    });
}

// Simpan preferensi tema
function saveThemePreference(theme) {
    localStorage.setItem("theme", theme);
}

// ============================================
// ⏳ ASYNCHRONOUS & PROMISE IMPLEMENTATION
// ============================================

// Promise-based data loading
function loadMatchData() {
    return new Promise((resolve, reject) => {
        showToast("Memuat data pertandingan...", "info");
        
        setTimeout(() => {
            const success = Math.random() > 0.2; // 80% success rate
            
            if (success) {
                resolve({
                    matches: [
                        { home: "Real Oviedo", away: "FC Barcelona", score: "1-3" },
                        { home: "Atletico Madrid", away: "Real Madrid", score: "5-2" }
                    ],
                    lastUpdated: new Date().toISOString()
                });
            } else {
                reject("Gagal memuat data pertandingan. Coba lagi nanti.");
            }
        }, 1500);
    });
}

// Async/Await implementation
async function initializeAppData() {
    try {
        showToast("Menginisialisasi aplikasi...", "info");
        
        const [matchData, userPreferences] = await Promise.all([
            loadMatchData(),
            loadUserPreferences()
        ]);
        
        showToast("Aplikasi siap!", "success");
        console.log("Data match:", matchData);
        console.log("Preferensi user:", userPreferences);
        
    } catch (error) {
        showToast(`Error inisialisasi: ${error}`, "error");
        console.error("Gagal inisialisasi:", error);
    }
}

function loadUserPreferences() {
    return new Promise((resolve) => {
        setTimeout(() => {
            resolve({
                theme: localStorage.getItem("theme") || "light",
                lastVisit: localStorage.getItem("lastVisit"),
                searchHistory: getFromStorage("searchHistory")
            });
        }, 500);
    });
}

// Simulasi loading data
function simulateDataLoad(itemName) {
    return new Promise((resolve) => {
        setTimeout(() => {
            showToast(`Data ${itemName} berhasil dimuat!`, "success");
            resolve({ data: `Detail ${itemName}`, loadedAt: new Date() });
        }, 1000);
    });
}

// ============================================
// 🌐 FETCH API IMPLEMENTATION
// ============================================

// Fetch data dari API external
async function fetchFootballNews() {
    try {
        showToast("Mengambil berita terbaru...", "info");
        
        const response = await fetch("https://jsonplaceholder.typicode.com/posts/1");
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const news = await response.json();
        showToast("Berita terbaru dimuat!", "success");
        
        // Simpan ke localStorage
        localStorage.setItem("latestNews", JSON.stringify({
            title: news.title,
            body: news.body,
            fetchedAt: new Date().toISOString()
        }));
        
        return news;
    } catch (error) {
        showToast("Gagal mengambil berita: " + error.message, "error");
        return getCachedNews();
    }
}

// Fetch data statistik pertandingan
async function fetchMatchStats(teams) {
    try {
        // Simulasi API call
        await new Promise(resolve => setTimeout(resolve, 1200));
        
        const mockStats = {
            possession: { home: 45, away: 55 },
            shots: { home: 8, away: 12 },
            corners: { home: 3, away: 6 }
        };
        
        showToast(`Statistik ${teams} dimuat!`, "success");
        return mockStats;
    } catch (error) {
        showToast("Gagal memuat statistik", "error");
    }
}

// Data cache fallback
function getCachedNews() {
    const cached = localStorage.getItem("latestNews");
    if (cached) {
        const news = JSON.parse(cached);
        showToast("Menggunakan berita cache", "info");
        return news;
    }
    return {
        title: "Berita Football Terkini",
        body: "Tetap update dengan perkembangan terbaru dunia sepakbola.",
        fetchedAt: new Date().toISOString()
    };
}

// ============================================
// 🔧 FUNGSI UTILITAS
// ============================================

// 🧃 Fungsi Toast Notification
function showToast(message, type = "info") {
    // Reset toast
    toast.className = "";
    toast.textContent = message;
    
    // Tambah class yang sesuai
    toast.classList.add(type, "show");
    
    // Auto hide setelah 3 detik
    setTimeout(() => {
        toast.classList.remove("show");
    }, 3000);
}

// 🪟 Custom Context Menu
function showCustomContextMenu(event, playerName) {
    // Hapus context menu sebelumnya jika ada
    const existingMenu = document.getElementById("customContextMenu");
    if (existingMenu) {
        existingMenu.remove();
    }
    
    // Buat custom context menu
    const contextMenu = document.createElement("div");
    contextMenu.id = "customContextMenu";
    contextMenu.innerHTML = `
        <div class="context-menu">
            <button onclick="viewPlayerStats('${playerName}')">📊 Lihat Statistik</button>
            <button onclick="addToFavorites('${playerName}')">⭐ Tambah Favorit</button>
            <button onclick="sharePlayer('${playerName}')">🔗 Bagikan</button>
        </div>
    `;
    
    contextMenu.style.position = "fixed";
    contextMenu.style.left = `${event.pageX}px`;
    contextMenu.style.top = `${event.pageY}px`;
    contextMenu.style.zIndex = "10000";
    
    document.body.appendChild(contextMenu);
    
    // Hapus context menu ketika klik di luar
    document.addEventListener("click", function removeContextMenu() {
        contextMenu.remove();
        document.removeEventListener("click", removeContextMenu);
    });
}

// 🎯 Fungsi context menu actions
function viewPlayerStats(playerName) {
    showToast(`Membuka statistik ${playerName}`, "info");
    // Bisa ditambahkan logika untuk menampilkan modal statistik
}

function addToFavorites(playerName) {
    const favorites = getFromStorage("favoritePlayers");
    if (!favorites.some(fav => fav.name === playerName)) {
        saveToStorage("favoritePlayers", {
            name: playerName,
            addedAt: new Date().toISOString()
        });
        showToast(`✅ ${playerName} ditambahkan ke favorit!`, "success");
    } else {
        showToast(`⭐ ${playerName} sudah ada di favorit!`, "info");
    }
}

function sharePlayer(playerName) {
    const shareText = `Lihat statistik ${playerName} di Football Press!`;
    if (navigator.share) {
        navigator.share({
            title: 'Football Press',
            text: shareText,
            url: window.location.href
        });
    } else {
        navigator.clipboard.writeText(window.location.href).then(() => {
            showToast(`Link untuk ${playerName} disalin!`, "success");
        });
    }
}

// 🌗 Fungsi Toggle Theme
function updateThemeButton() {
    if (document.body.classList.contains("dark-mode")) {
        toggleTheme.textContent = "☀️ Mode Terang";
    } else {
        toggleTheme.textContent = "🌙 Mode Gelap";
    }
}

// ============================================
// 🚀 INISIALISASI APLIKASI
// ============================================

// Event Listeners dasar
document.addEventListener("DOMContentLoaded", function() {
    // Load tema yang tersimpan
    const savedTheme = localStorage.getItem("theme");
    if (savedTheme === "dark") {
        document.body.classList.add("dark-mode");
    }
    updateThemeButton();
    
    // Simpan waktu kunjungan terakhir
    localStorage.setItem("lastVisit", new Date().toISOString());
    
    // Setup event listeners
    setupEventListeners();
    
    // Inisialisasi data aplikasi
    initializeAppData();
    fetchFootballNews();
    
    // Sembunyikan keyboard hint setelah 5 detik
    setTimeout(() => {
        if (keyboardHint) keyboardHint.style.opacity = '0';
    }, 5000);
});

function setupEventListeners() {
    // Search functionality
    searchBtn.addEventListener("click", handleSearch);
    searchInput.addEventListener("keypress", function(e) {
        if (e.key === "Enter") handleSearch();
    });
    
    // Theme toggle
    toggleTheme.addEventListener("click", toggleThemeHandler);
    
    // Logout confirmation
    if (logoutBtn) {
        logoutBtn.addEventListener("click", function(e) {
            e.preventDefault();
            showLogoutConfirm();
        });
    }
    
    // About page
    if (aboutBtn) {
        aboutBtn.addEventListener("click", function(e) {
            e.preventDefault();
            showAboutInfo();
        });
    }
    
    // Tambahkan feedback button ke footer
    addFeedbackButton();
}

function handleSearch() {
    const query = searchInput.value.trim();
    if (query) {
        showToast(`Hasil pencarian untuk: "${query}"`, "info");
        saveSearchHistory(query);
        // Simulasi proses pencarian
        simulateSearch(query);
    } else {
        showToast("Masukkan kata kunci untuk mencari!", "warning");
    }
}

function toggleThemeHandler() {
    document.body.classList.toggle("dark-mode");
    
    if (document.body.classList.contains("dark-mode")) {
        saveThemePreference("dark");
        showToast("Mode Gelap Diaktifkan", "success");
    } else {
        saveThemePreference("light");
        showToast("Mode Terang Diaktifkan", "success");
    }
    
    updateThemeButton();
}

function showLogoutConfirm() {
    showCustomConfirm("Konfirmasi Logout", "Apakah Anda yakin ingin logout?")
        .then(confirmed => {
            if (confirmed) {
                showToast("Anda berhasil logout!", "success");
                // Simulasi redirect
                setTimeout(() => {
                    window.location.href = "login.html";
                }, 1500);
            }
        });
}

function showAboutInfo() {
    showToast("Football Press v1.0 - Platform berita sepakbola terupdate", "info");
}

function simulateSearch(query) {
    // Simulasi proses pencarian
    setTimeout(() => {
        const results = [
            `Hasil untuk "${query}"`,
            `Berita terkait ${query}`,
            `Statistik ${query}`
        ];
        console.log("Hasil pencarian:", results);
    }, 800);
}

function addFeedbackButton() {
    const footer = document.querySelector("footer .footer-content");
    if (footer && !document.getElementById("feedbackBtn")) {
        const feedbackBtn = document.createElement("button");
        feedbackBtn.id = "feedbackBtn";
        feedbackBtn.textContent = "💬 Beri Masukan";
        
        feedbackBtn.addEventListener("click", showFeedbackPrompt);
        footer.appendChild(feedbackBtn);
    }
}

// Export functions untuk global access (jika diperlukan)
window.viewPlayerStats = viewPlayerStats;
window.addToFavorites = addToFavorites;
window.sharePlayer = sharePlayer;

