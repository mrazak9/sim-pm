<template>
    <div class="page-container">
        <div class="page-header">
            <h1 class="page-title">Dashboard Audit</h1>
            <p class="page-subtitle">Informasi lengkap tentang audit internal dan eksternal</p>
        </div>

        <div class="coming-soon-card">
            <div class="icon-wrapper">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
            <h2 class="coming-soon-title">Coming Soon</h2>
            <p class="coming-soon-text">Dashboard audit sedang dalam pengembangan</p>
            <div class="feature-list">
                <div class="feature-item">📋 Jadwal Audit</div>
                <div class="feature-item">🔍 Temuan Audit</div>
                <div class="feature-item">✅ Status Tindak Lanjut</div>
                <div class="feature-item">📊 Statistik Audit</div>
            </div>
        </div>
    </div>
</template>

<script setup>
// Page will be developed later
</script>

<style scoped>
.page-container {
    padding: 2rem;
    max-width: 1400px;
    margin: 0 auto;
}

.page-header {
    margin-bottom: 2rem;
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
    color: #111827;
    margin-bottom: 0.5rem;
}

.page-subtitle {
    font-size: 1rem;
    color: #6b7280;
}

.coming-soon-card {
    background: white;
    border-radius: 16px;
    padding: 4rem 2rem;
    text-align: center;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.icon-wrapper {
    display: inline-flex;
    padding: 1.5rem;
    background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
    border-radius: 50%;
    margin-bottom: 1.5rem;
}

.icon {
    width: 48px;
    height: 48px;
    color: white;
}

.coming-soon-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #111827;
    margin-bottom: 0.5rem;
}

.coming-soon-text {
    font-size: 1rem;
    color: #6b7280;
    margin-bottom: 2rem;
}

.feature-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
    max-width: 800px;
    margin: 0 auto;
}

.feature-item {
    padding: 1rem;
    background: #f9fafb;
    border-radius: 8px;
    font-size: 0.875rem;
    color: #374151;
}

@media (max-width: 640px) {
    .page-container {
        padding: 1rem;
    }

    .page-title {
        font-size: 1.5rem;
    }

    .feature-list {
        grid-template-columns: 1fr;
    }
}
</style>
