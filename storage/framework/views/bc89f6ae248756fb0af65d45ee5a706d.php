<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Terahumi - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes pulse-red {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .pulse-red {
            animation: pulse-red 1s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes slideIn {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .slide-in {
            animation: slideIn 0.3s ease-out;
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-100">
    
    <header class="bg-gray-800 shadow-lg border-b border-gray-700">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <i class="fas fa-server text-3xl text-blue-500"></i>
                    <div>
                        <h1 class="text-2xl font-bold text-white">Terahumi🎚️</h1>
                        <p class="text-sm text-gray-400">Sistem Pemantauan Suhu & Kelembapan Secara Real-time</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 rounded-full bg-green-500 animate-pulse"></div>
                    <span class="text-sm text-gray-300">Live</span>
                </div>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-6 py-8">
        
        <!-- Warning Banner (27-29.9°C) -->
        <div id="warningBanner" class="hidden mb-6 bg-yellow-600 border-l-4 border-yellow-800 p-4 rounded-lg slide-in">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-exclamation-triangle text-2xl"></i>
                    <div>
                        <h3 class="font-bold text-lg">⚠️ PERINGATAN SUHU TINGGI!</h3>
                        <p class="text-sm">Suhu ruangan tinggi (≥27°C). Harap perhatikan suhu pada ruangan.</p>
                    </div>
                </div>
                <i class="fas fa-bell-slash text-2xl"></i>
            </div>
        </div>

        <!-- Critical Banner (≥30°C) -->
        <div id="criticalBanner" class="hidden mb-6 bg-red-600 border-l-4 border-red-800 p-4 rounded-lg slide-in">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-exclamation-circle text-2xl pulse-red"></i>
                    <div>
                        <h3 class="font-bold text-lg">🔴 CRITICAL - SUHU SANGAT TINGGI!</h3>
                        <p class="text-sm">Suhu ruangan mencapai level critical (≥30°C). Buzzer telah diaktifkan!</p>
                    </div>
                </div>
                <i class="fas fa-bell text-2xl pulse-red"></i>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700 hover:border-blue-500 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-blue-600 rounded-lg">
                        <i class="fas fa-thermometer-half text-2xl text-white"></i>
                    </div>
                    <span id="tempStatus" class="px-3 py-1 text-xs font-semibold rounded-full bg-green-600">Normal</span>
                </div>
                <h3 class="text-gray-400 text-sm font-medium mb-1">Suhu Ruangan</h3>
                <div class="flex items-baseline space-x-2">
                    <p id="currentTemp" class="text-4xl font-bold text-white">--</p>
                    <span class="text-xl text-gray-400">°C</span>
                </div>
                <p class="text-xs text-gray-500 mt-2">Rata-rata 24 jam: <span id="avgTemp" class="text-gray-300">--</span>°C</p>
            </div>

            <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700 hover:border-cyan-500 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-cyan-600 rounded-lg">
                        <i class="fas fa-tint text-2xl text-white"></i>
                    </div>
                </div>
                <h3 class="text-gray-400 text-sm font-medium mb-1">Kelembaban</h3>
                <div class="flex items-baseline space-x-2">
                    <p id="currentHum" class="text-4xl font-bold text-white">--</p>
                    <span class="text-xl text-gray-400">%</span>
                </div>
                <p class="text-xs text-gray-500 mt-2">Rata-rata 24 jam: <span id="avgHum" class="text-gray-300">--</span>%</p>
            </div>

            <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700 hover:border-yellow-500 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div id="buzzerIcon" class="p-3 bg-gray-600 rounded-lg">
                        <i class="fas fa-bell text-2xl text-white"></i>
                    </div>
                </div>
                <h3 class="text-gray-400 text-sm font-medium mb-1">Status Buzzer</h3>
                <p id="buzzerStatus" class="text-4xl font-bold text-white">Mati</p>
                <p class="text-xs text-gray-500 mt-2">Alarm otomatis ≥30°C (Critical)</p>
            </div>

            <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700 hover:border-red-500 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-red-600 rounded-lg">
                        <i class="fas fa-exclamation-circle text-2xl text-white"></i>
                    </div>
                </div>
                <h3 class="text-gray-400 text-sm font-medium mb-1">Peringatan (24 Jam)</h3>
                <p id="warningCount" class="text-4xl font-bold text-white">--</p>
                <p class="text-xs text-gray-500 mt-2">Total kejadian suhu tinggi</p>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            
            <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700">
                <h3 class="text-lg font-semibold mb-4 flex items-center">
                    <i class="fas fa-chart-line text-blue-500 mr-2"></i>
                    Grafik Suhu (24 Jam Terakhir)
                </h3>
                <canvas id="tempChart"></canvas>
            </div>

            <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700">
                <h3 class="text-lg font-semibold mb-4 flex items-center">
                    <i class="fas fa-chart-area text-cyan-500 mr-2"></i>
                    Grafik Kelembaban (24 Jam Terakhir)
                </h3>
                <canvas id="humChart"></canvas>
            </div>

        </div>

        <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700">
            <h3 class="text-lg font-semibold mb-4 flex items-center justify-between">
                <span>
                    <i class="fas fa-history text-purple-500 mr-2"></i>
                    Data Terbaru
                </span>
                <span class="text-sm text-gray-400">Update: <span id="lastUpdate">--</span></span>
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-700 text-gray-300">
                        <tr>
                            <th class="px-4 py-3 text-left">Waktu</th>
                            <th class="px-4 py-3 text-left">Suhu (°C)</th>
                            <th class="px-4 py-3 text-left">Kelembaban (%)</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Buzzer</th>
                        </tr>
                    </thead>
                    <tbody id="dataTable" class="divide-y divide-gray-700">
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <script>
        const API_URL = '/api';
        const UPDATE_INTERVAL = 5000;
        
        let tempChart, humChart;

        function initCharts() {
            const chartOptions = {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { legend: { display: false } },
                scales: {
                    x: { 
                        grid: { color: 'rgba(75, 85, 99, 0.3)' },
                        ticks: { color: '#9CA3AF' }
                    },
                    y: { 
                        grid: { color: 'rgba(75, 85, 99, 0.3)' },
                        ticks: { color: '#9CA3AF' }
                    }
                }
            };

            const tempCtx = document.getElementById('tempChart').getContext('2d');
            tempChart = new Chart(tempCtx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Suhu (°C)',
                        data: [],
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: chartOptions
            });

            const humCtx = document.getElementById('humChart').getContext('2d');
            humChart = new Chart(humCtx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Kelembaban (%)',
                        data: [],
                        borderColor: '#06B6D4',
                        backgroundColor: 'rgba(6, 182, 212, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: chartOptions
            });
        }

        async function fetchStatistics() {
            try {
                const response = await fetch(`${API_URL}/sensor/statistics`);
                const result = await response.json();
                
                console.log('📊 Statistics Response:', result);
                
                if (result.success) {
                    const data = result.data;
                    
                    console.log('🌡️ Current Temperature:', data.current_temperature);
                    console.log('📍 Current Status:', data.current_status);
                    console.log('🔔 Buzzer Active:', data.buzzer_active);
                    
                    document.getElementById('currentTemp').textContent = data.current_temperature;
                    document.getElementById('avgTemp').textContent = data.avg_temperature_24h;
                    document.getElementById('currentHum').textContent = data.current_humidity;
                    document.getElementById('avgHum').textContent = data.avg_humidity_24h;
                    document.getElementById('warningCount').textContent = data.warning_count_24h;
                    document.getElementById('lastUpdate').textContent = data.last_update;
                    
                    const tempStatus = document.getElementById('tempStatus');
                    const warningBanner = document.getElementById('warningBanner');
                    const criticalBanner = document.getElementById('criticalBanner');
                    
                    // Check if elements exist
                    if (!warningBanner || !criticalBanner) {
                        console.error('❌ Banner elements not found!');
                        return;
                    }
                    
                    // Reset banners
                    warningBanner.classList.add('hidden');
                    criticalBanner.classList.add('hidden');
                    
                    if (data.current_status === 'critical') {
                        // CRITICAL: ≥30°C
                        console.log('🔴 Status: CRITICAL - Showing red banner');
                        tempStatus.textContent = 'Kritis';
                        tempStatus.className = 'px-3 py-1 text-xs font-semibold rounded-full bg-red-600 pulse-red';
                        criticalBanner.classList.remove('hidden');
                    } else if (data.current_status === 'warning') {
                        // WARNING: 27-29.9°C
                        console.log('🟡 Status: WARNING - Showing yellow banner');
                        tempStatus.textContent = 'Peringatan';
                        tempStatus.className = 'px-3 py-1 text-xs font-semibold rounded-full bg-yellow-600';
                        warningBanner.classList.remove('hidden');
                    } else {
                        // NORMAL: <27°C
                        console.log('🟢 Status: NORMAL - No banner');
                        tempStatus.textContent = 'Normal';
                        tempStatus.className = 'px-3 py-1 text-xs font-semibold rounded-full bg-green-600';
                    }
                    
                    const buzzerStatus = document.getElementById('buzzerStatus');
                    const buzzerIcon = document.getElementById('buzzerIcon');
                    
                    if (buzzerStatus && buzzerIcon) {
                        if (data.buzzer_active) {
                            console.log('🔊 Buzzer: ACTIVE');
                            buzzerStatus.textContent = 'Aktif';
                            buzzerIcon.className = 'p-3 bg-red-600 rounded-lg pulse-red';
                        } else {
                            console.log('🔇 Buzzer: INACTIVE');
                            buzzerStatus.textContent = 'Mati';
                            buzzerIcon.className = 'p-3 bg-gray-600 rounded-lg';
                        }
                    }
                } else {
                    console.error('❌ API Error:', result);
                }
            } catch (error) {
                console.error('❌ Fetch Error:', error);
            }
        }

        async function fetchChartData() {
            try {
                const response = await fetch(`${API_URL}/sensor/chart-data`);
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    const labels = result.data.map(item => {
                        const date = new Date(item.created_at);
                        return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                    });
                    
                    const temps = result.data.map(item => parseFloat(item.temperature));
                    const hums = result.data.map(item => parseFloat(item.humidity));
                    
                    tempChart.data.labels = labels;
                    tempChart.data.datasets[0].data = temps;
                    tempChart.update();
                    
                    humChart.data.labels = labels;
                    humChart.data.datasets[0].data = hums;
                    humChart.update();
                }
            } catch (error) {
                console.error('Error fetching chart data:', error);
            }
        }

        async function fetchHistory() {
            try {
                const response = await fetch(`${API_URL}/sensor/history?per_page=10`);
                const result = await response.json();
                
                if (result.success && result.data.data.length > 0) {
                    const tbody = document.getElementById('dataTable');
                    tbody.innerHTML = '';
                    
                    result.data.data.forEach(item => {
                        const row = document.createElement('tr');
                        row.className = 'hover:bg-gray-700 transition-colors';
                        
                        const date = new Date(item.created_at);
                        const formattedDate = date.toLocaleString('id-ID', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                        
                        let statusBadge = '';
                        if (item.status === 'critical') {
                            statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-red-600 font-semibold">Kritis</span>';
                        } else if (item.status === 'warning') {
                            statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-yellow-600 font-semibold">Peringatan</span>';
                        } else {
                            statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-green-600 font-semibold">Normal</span>';
                        }
                        
                        const buzzerBadge = item.buzzer_status 
                            ? '<span class="px-2 py-1 text-xs rounded-full bg-red-500 font-semibold"><i class="fas fa-bell"></i> Aktif</span>'
                            : '<span class="px-2 py-1 text-xs rounded-full bg-gray-600 font-semibold"><i class="fas fa-bell-slash"></i> Mati</span>';
                        
                        row.innerHTML = `
                            <td class="px-4 py-3 text-gray-300">${formattedDate}</td>
                            <td class="px-4 py-3 font-semibold text-blue-400">${item.temperature}°C</td>
                            <td class="px-4 py-3 font-semibold text-cyan-400">${item.humidity}%</td>
                            <td class="px-4 py-3">${statusBadge}</td>
                            <td class="px-4 py-3">${buzzerBadge}</td>
                        `;
                        
                        tbody.appendChild(row);
                    });
                }
            } catch (error) {
                console.error('Error fetching history:', error);
            }
        }

        async function updateDashboard() {
            await fetchStatistics();
            await fetchChartData();
            await fetchHistory();
        }

        document.addEventListener('DOMContentLoaded', function() {
            console.log('Dashboard initialized');
            initCharts();
            updateDashboard();
            setInterval(updateDashboard, UPDATE_INTERVAL);
        });
    </script>

</body>
</html><?php /**PATH C:\Users\reyha\OneDrive\Documents\OtwLulus\TA\WEB\TemperHumi\resources\views/dashboard.blade.php ENDPATH**/ ?>