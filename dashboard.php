<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khodiyar Furniture - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
        }
        .sidebar-item:hover {
            background-color: #f1f5f9;
            border-left: 4px solid #3b82f6;
        }
        .sidebar-item.active {
            background-color: #e2e8f0;
            border-left: 4px solid #3b82f6;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <div class="hidden md:flex md:flex-shrink-0">
        <div class="flex flex-col w-64 bg-white border-r border-gray-200">
            <div class="flex items-center justify-center h-16 px-4 bg-blue-600">
                <div class="flex items-center">
                    <img src="https://placehold.co/40x40?text=KF" alt="Khodiyar Furniture Logo with initials KF" class="h-8 w-8 rounded-full mr-2">
                    <span class="text-white font-semibold text-lg">Khodiyar Furniture</span>
                </div>
            </div>
            <div class="flex flex-col flex-grow overflow-y-auto">
                <nav class="flex-1 px-2 py-4 space-y-1">
                    <a href="dashboard.php" class="sidebar-item active flex items-center px-4 py-2 text-sm font-medium text-gray-900 rounded-md">
                        <i data-feather="home" class="mr-3 h-5 w-5 text-blue-500"></i>
                        Dashboard
                    </a>
                    <a href="add_stock.php" class="sidebar-item flex items-center px-4 py-2 text-sm font-medium text-gray-700 rounded-md hover:text-gray-900">
                        <i data-feather="shopping-cart" class="mr-3 h-5 w-5 text-blue-500"></i>
                        Add Stock
                    </a>
                    <a href="purchase.php" class="sidebar-item flex items-center px-4 py-2 text-sm font-medium text-gray-700 rounded-md hover:text-gray-900">
                        <i data-feather="truck" class="mr-3 h-5 w-5 text-blue-500"></i>
                        Purchase Stock
                    </a>
                    <a href="sales.php" class="sidebar-item flex items-center px-4 py-2 text-sm font-medium text-gray-700 rounded-md hover:text-gray-900">
                        <i data-feather="dollar-sign" class="mr-3 h-5 w-5 text-blue-500"></i>
                        Sales
                    </a>
                    <a href="profit_loss.php" class="sidebar-item flex items-center px-4 py-2 text-sm font-medium text-gray-700 rounded-md hover:text-gray-900">
                        <i data-feather="trending-up" class="mr-3 h-5 w-5 text-blue-500"></i>
                        Profit/Loss
                    </a>
                    <a href="manage_stock.php" class="sidebar-item flex items-center px-4 py-2 text-sm font-medium text-gray-700 rounded-md hover:text-gray-900">
                        <i data-feather="package" class="mr-3 h-5 w-5 text-blue-500"></i>
                        Stock Management
                    </a>
                    <a href="db.php" class="sidebar-item flex items-center px-4 py-2 text-sm font-medium text-gray-700 rounded-md hover:text-gray-900">
                        <i data-feather="database" class="mr-3 h-5 w-5 text-blue-500"></i>
                        Database
                    </a>
                </nav>
            </div>
            <div class="p-4">
                <button class="w-full flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
                    <i data-feather="logout.php" class="mr-2 h-4 w-4"></i>
                    Logout
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex flex-col flex-1 overflow-hidden">
        <!-- Top Navigation -->
        <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
            <div class="flex items-center">
                <button class="p-1 mr-2 text-gray-500 rounded-md md:hidden hover:text-gray-600 hover:bg-gray-100 focus:outline-none focus:ring">
                    <i data-feather="menu"></i>
                </button>
                <h1 class="text-xl font-semibold text-gray-900">Dashboard Overview</h1>
            </div>
            <div class="flex items-center">
                <div class="relative">
                    <button class="p-1 text-gray-500 rounded-full hover:text-gray-600 focus:outline-none focus:ring">
                        <i data-feather="bell"></i>
                    </button>
                    <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                </div>
                <div class="ml-4">
                    <div class="flex items-center">
                        <img src="https://placehold.co/40x40?text=AD" alt="Admin profile picture" class="h-8 w-8 rounded-full">
                        <span class="ml-2 text-sm font-medium text-gray-700">Admin</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <main class="flex-1 overflow-y-auto p-4">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4 mb-6">
                <div class="stat-card bg-white rounded-lg shadow p-6 transition duration-300 ease-in-out">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Products</p>
                            <p class="text-2xl font-semibold text-gray-900">247</p>
                        </div>
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                            <i data-feather="package"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-sm font-medium text-green-500">+12% from last month</span>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-lg shadow p-6 transition duration-300 ease-in-out">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Monthly Sales</p>
                            <p class="text-2xl font-semibold text-gray-900">₹187,430</p>
                        </div>
                        <div class="p-3 rounded-full bg-green-100 text-green-600">
                            <i data-feather="dollar-sign"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-sm font-medium text-green-500">+8% from last month</span>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-lg shadow p-6 transition duration-300 ease-in-out">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Current Profit</p>
                            <p class="text-2xl font-semibold text-gray-900">₹42,560</p>
                        </div>
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                            <i data-feather="trending-up"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-sm font-medium text-green-500">+5.6% from last month</span>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-lg shadow p-6 transition duration-300 ease-in-out">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Low Stock Items</p>
                            <p class="text-2xl font-semibold text-gray-900">14</p>
                        </div>
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                            <i data-feather="alert-circle"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-sm font-medium text-red-500">Needs attention</span>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-900">Sales Overview</h2>
                        <select class="text-sm rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option>Last 7 days</option>
                            <option selected>Last 30 days</option>
                            <option>Last 90 days</option>
                        </select>
                    </div>
                    <canvas id="salesChart" height="00"></canvas>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-500">Top Selling Products</h2>
                        <select class="text-sm rounded-md border-gray-00 shadow-sm focus:border-blue-00 focus:ring-blue-00">
                            <option selected>This Month</option>
                            <option>Last Month</option>
                            <option>This Year</option>
                        </select>
                    </div>
                    <canvas id="topProductsChart" height="00"></canvas>
                </div>
            </div>

            <!-- Recent Activity & Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Recent Transactions</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transaction ID</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Today, 10:45 AM</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">#TX-78945</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">₹15,750</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Today, 09:30 AM</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">#TX-78944</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">₹8,430</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Yesterday, 04:15 PM</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">#TX-78943</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">₹22,890</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Yesterday, 01:30 PM</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">#TX-78942</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">₹5,670</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h2>
                    <div class="space-y-4">
                        <a href="#" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition duration-300">
                            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                                <i data-feather="plus"></i>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-900">Add New Stock</h3>
                                <p class="text-sm text-gray-500">Add new furniture items to inventory</p>
                            </div>
                        </a>
                        <a href="#" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition duration-300">
                            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                                <i data-feather="shopping-cart"></i>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-900">Create New Sale</h3>
                                <p class="text-sm text-gray-500">Process customer purchase</p>
                            </div>
                        </a>
                        <a href="#" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition duration-300">
                            <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                                <i data-feather="truck"></i>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-900">Record Purchase</h3>
                                <p class="text-sm text-gray-500">Add new stock purchase</p>
                            </div>
                        </a>
                        <a href="#" class="flex items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition duration-300">
                            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                                <i data-feather="database"></i>
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-900">View Reports</h3>
                                <p class="text-sm text-gray-500">Generate profit/loss reports</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
<script>
    // Initialize Feather Icons
    feather.replace();

    // Utility function → safe chart data
    function getSafeData(data, defaultLabels, defaultMax) {
        if (!data || !data.length) {
            return {
                labels: ['No Data'],
                values: [0],
                max: defaultMax
            };
        }
        return {
            labels: defaultLabels,
            values: data,
            max: Math.max(...data) + Math.round(Math.max(...data) * 0.2) // +20% headroom
        };
    }

    document.addEventListener('DOMContentLoaded', function() {
        // ===== Sales Chart =====
        const salesChartCtx = document.getElementById('salesChart').getContext('2d');
        const salesRawData = []; // 👈 yaha data ho to daal do (agar empty raha to fallback kaam karega)

        const safeSales = getSafeData(
            salesRawData,
            ['1 Jan', '5 Jan', '10 Jan', '15 Jan', '20 Jan', '25 Jan', '30 Jan'],
            1000
        );

        new Chart(salesChartCtx, {
            type: 'line',
            data: {
                labels: safeSales.labels,
                datasets: [{
                    label: 'Daily Sales (₹)',
                    data: safeSales.values,
                    backgroundColor: 'rgba(59, 130, 246, 0.05)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(59, 130, 246, 1)',
                    pointRadius: 4,
                    tension: 0.3,
                    fill: true
                    
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        min: 0,
                        max: safeSales.max,
                        ticks: {
                            stepSize: Math.ceil(safeSales.max / 5),
                            callback: function(value) {
                                return '₹' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // ===== Top Products Chart =====
        const topProductsChartCtx = document.getElementById('topProductsChart').getContext('2d');
        const productRawData = []; // 👈 yaha data ho to daal do

        const safeProducts = getSafeData(
            productRawData,
            ['Wooden Sofa', 'Dining Table', 'Bookshelf', 'Coffee Table', 'Bed Frame'],
            10
        );

        new Chart(topProductsChartCtx, {
            type: 'bar',
            data: {
                labels: safeProducts.labels,
                datasets: [{
                    label: 'Units Sold',
                    data: safeProducts.values,
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.7)',
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(124, 58, 237, 0.7)',
                        'rgba(245, 158, 11, 0.7)',
                        'rgba(239, 68, 68, 0.7)'
                    ],
                    borderColor: [
                        'rgba(59, 130, 246, 1)',
                        'rgba(16, 185, 129, 1)',
                        'rgba(124, 58, 237, 1)',
                        'rgba(245, 158, 11, 1)',
                        'rgba(239, 68, 68, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        min: 0,
                        max: safeProducts.max,
                        ticks: {
                            stepSize: Math.ceil(safeProducts.max / 5)
                        }
                    }
                }
            }
        });
    });

    // Mobile menu toggle
    document.querySelector('[data-feather="menu"]').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('hidden');
    });
</script>

      <!-- <script> 
        // Initialize Feather Icons
        feather.replace();

        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
            // Sales Chart
            const salesChartCtx = document.getElementById('salesChart').getContext('2d');
            const salesChart = new Chart(salesChartCtx, {
                type: 'line',
                data: {
                    labels: ['1 Jan', '5 Jan', '10 Jan', '15 Jan', '20 Jan', '25 Jan', '30 Jan'],
                    datasets: [{
                        label: 'Daily Sales (₹)',
                        data: [4500, 5800, 6200, 8100, 9200, 8700, 10500],
                        backgroundColor: 'rgba(59, 130, 246, 0.05)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 2,
                        pointBackgroundColor: 'rgba(59, 130, 246, 1)',
                        pointRadius: 4,
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₹' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });

            // Top Products Chart
            const topProductsChartCtx = document.getElementById('topProductsChart').getContext('2d');
            const topProductsChart = new Chart(topProductsChartCtx, {
                type: 'bar',
                data: {
                    labels: ['Wooden Sofa', 'Dining Table', 'Bookshelf', 'Coffee Table', 'Bed Frame'],
                    datasets: [{
                        label: 'Units Sold',
                        data: [45, 38, 29, 20, 15],
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.7)',
                            'rgba(16, 185, 129, 0.7)',
                            'rgba(124, 58, 237, 0.7)',
                            'rgba(245, 158, 11, 0.7)',
                            'rgba(239, 68, 68, 0.7)'
                        ],
                        borderColor: [
                            'rgba(59, 130, 246, 1)',
                            'rgba(16, 185, 129, 1)',
                            'rgba(124, 58, 237, 1)',
                            'rgba(245, 158, 11, 1)',
                            'rgba(239, 68, 68, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 5
                            }
                        }
                    }
                }
            });
        });

        // Mobile menu toggle
        document.querySelector('[data-feather="menu"]').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('hidden');
        });
     </script>  -->
</body>
</html>
