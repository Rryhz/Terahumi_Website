<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Monitoring Ruang Server - Dashboard</title>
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
    
    <!-- Header -->
    <header class="bg-gray-800 shadow-lg border-b border-gray-700">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <i class="fas fa-server text-3xl text-blue-500"></i>
                    <div>
                        <h1 class="text-2xl font-bold text-white">Monitoring Ruang Server</h1>
                        <p class="text-sm text-gray-400">Sistem Pemantauan Real-time</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 rounded-full bg-green-500 animate-pulse"></div>
                    <span class="text-sm text-gray-300">Live</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-6 py-8">
        
        <!-- Alert Banner -->
        <div id="alertBanner" class="hidden mb-6 bg-red-600 border-l-4 border-red-800 p-4 rounded-lg slide-in">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-exclamation-triangle text-2xl pulse-red"></i>
                    <div>
                        <h3 class="font-bold text-lg">PERINGATAN SUHU TINGGI!</h3>
                        <p class="text-sm">Suhu ruangan melebihi batas normal (>27°C). Buzzer telah diaktifkan.</p>
                    </div>
                </div>
                <i class="fas fa-bell text-2xl pulse-red"></i>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <!-- Temperature Card -->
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

            <!-- Humidity Card -->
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

            <!-- Buzzer Status Card -->
            <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700 hover:border-yellow-500 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div id="buzzerIcon" class="p-3 bg-gray-600 rounded-lg">
                        <i class="fas fa-bell text-2xl text-white"></i>
                    </div>
                </div>
                <h3 class="text-gray-400 text-sm font-medium mb-1">Status Buzzer</h3>
                <p id="buzzerStatus" class="text-4xl font-bold text-white">Mati</p>
                <p class="text-xs text-gray-500 mt-2">Alarm otomatis >27°C</p>
            </div>

            <!-- Warning Count Card -->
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

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            
            <!-- Temperature Chart -->
            <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700">
                <h3 class="text-lg font-semibold mb-4 flex items-center">
                    <i class="fas fa-chart-line text-blue-500 mr-2"></i>
                    Grafik Suhu (24 Jam Terakhir)
                </h3>
                <canvas id="tempChart"></canvas>
            </div>

            <!-- Humidity Chart -->
            <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700">
                <h3 class="text-lg font-semibold mb-4 flex items-center">
                    <i class="fas fa-chart-area text-cyan-500 mr-2"></i>
                    Grafik Kelembaban (24 Jam Terakhir)
                </h3>
                <canvas id="humChart"></canvas>
            </div>

        </div>

        <!-- Recent Data Table -->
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
        // Configuration
        const API_URL = '/api';
        const UPDATE_INTERVAL = 5000; // 5 detik
        
        let tempChart, humChart;

        // Initialize Charts
        function initCharts() {
            const chartOptions = {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false }
                },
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

            // Temperature Chart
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

            // Humidity Chart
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

        // Fetch Statistics
        async function fetchStatistics() {
            try {
                const response = await fetch(`${API_URL}/sensor/statistics`);
                const result = await response.json();
                
                if (result.success) {
                    const data = result.data;
                    
                    // Update temperature
                    document.getElementById('currentTemp').textContent = data.current_temperature;
                    document.getElementById('avgTemp').textContent = data.avg_temperature_24h;
                    
                    // Update humidity
                    document.getElementById('currentHum').textContent = data.current_humidity;
                    document.getElementById('avgHum').textContent = data.avg_humidity_24h;
                    
                    // Update warning count
                    document.getElementById('warningCount').textContent = data.warning_count_24h;
                    
                    // Update last update time
                    document.getElementById('lastUpdate').textContent = data.last_update;
                    
                    // Update status
                    const tempStatus = document.getElementById('tempStatus');
                    const alertBanner = document.getElementById('alertBanner');
                    
                    if (data.current_status === 'critical') {
                        tempStatus.textContent = 'Kritis';
                        tempStatus.className = 'px-3 py-1 text-xs font-semibold rounded-full bg-red-600 pulse-red';
                        alertBanner.classList.remove('hidden');
                    } else if (data.current_status === 'warning') {
                        tempStatus.textContent = 'Peringatan';
                        tempStatus.className = 'px-3 py-1 text-xs font-semibold rounded-full bg-yellow-600';
                        alertBanner.classList.remove('hidden');
                    } else {
                        tempStatus.textContent = 'Normal';
                        tempStatus.className = 'px-3 py-1 text-xs font-semibold rounded-full bg-green-600';
                        alertBanner.classList.add('hidden');
                    }
                    
                    // Update buzzer status
                    const buzzerStatus = document.getElementById('buzzerStatus');
                    const buzzerIcon = document.getElementById('buzzerIcon');
                    
                    if (data.buzzer_active) {
                        buzzerStatus.textContent = 'Aktif';
                        buzzerIcon.className = 'p-3 bg-red-600 rounded-lg pulse-red';
                    } else {
                        buzzerStatus.textContent = 'Mati';
                        buzzerIcon.className = 'p-3 bg-gray-600 rounded-lg';
                    }
                }
            } catch (error) {
                console.error('Error fetching statistics:', error);
            }
        }<?php /**PATH C:\Users\reyha\OneDrive\Documents\OtwLulus\TA\WEB\TemperHumi\resources\views/welcome.blade.php ENDPATH**/ ?>