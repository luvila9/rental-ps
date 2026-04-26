<?= $this->extend('backend/template/layout-admin') ?>
<?= $this->section('sidebar') ?>
<?= view('backend/template/sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="w-full p-4">
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        
        <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-normal text-gray-500 dark:text-gray-400">Total Revenue</h3>
                
                <?php if (isset($perc_revenue)): ?>
                <span class="text-sm font-medium px-2.5 py-0.5 rounded 
                    <?= $perc_revenue['is_positive'] 
                        ? 'text-green-500 bg-green-100 dark:bg-green-900 dark:text-green-300' 
                        : 'text-red-500 bg-red-100 dark:bg-red-900 dark:text-red-300' ?>">
                    <?= $perc_revenue['value'] ?>%
                    <i class="fa-solid <?= $perc_revenue['is_positive'] ? 'fa-arrow-up' : 'fa-arrow-down' ?> ml-1"></i>
                </span>
                <?php endif; ?>
            </div>
            <div class="text-3xl font-bold text-gray-900 dark:text-white">Rp <?= number_format($total_revenue ?? 0, 0, ',', '.') ?></div>
            <div class="flex items-center mt-2 text-sm text-gray-500 dark:text-gray-400">
                Vs Bulan Lalu
            </div>
        </div>

        <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-normal text-gray-500 dark:text-gray-400">New Users</h3>
                <span class="text-sm font-medium text-green-500 bg-green-100 px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">
                    +<?= $new_users ?? 0 ?> Bulan ini
                </span>
            </div>
            <div class="text-3xl font-bold text-gray-900 dark:text-white"><?= $total_users ?? 0 ?></div>
            <div class="flex items-center mt-2 text-sm text-gray-500 dark:text-gray-400">
                Total User Terdaftar
            </div>
        </div>

        <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-normal text-gray-500 dark:text-gray-400">F&B Sold</h3>
            </div>
            <div class="text-3xl font-bold text-gray-900 dark:text-white"><?= $products_sold ?? 0 ?> <span class="text-sm font-normal text-gray-500">Items</span></div>
            <div class="flex items-center mt-2 text-sm text-gray-500 dark:text-gray-400">
                Transaksi F&B Sukses
            </div>
        </div>

        <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-normal text-gray-500 dark:text-gray-400">Active Bookings</h3>
                <span class="text-sm font-medium text-blue-500 bg-blue-100 px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">Live</span>
            </div>
            <div class="text-3xl font-bold text-gray-900 dark:text-white"><?= $active_sessions ?? 0 ?></div>
            <div class="flex items-center mt-2 text-sm text-gray-500 dark:text-gray-400">
                <div class="h-2.5 w-2.5 rounded-full bg-green-500 mr-2 animate-pulse"></div>
                PC Sedang Digunakan
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-4">
        
        <div class="col-span-2 p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Revenue Analytics (<?= date('Y') ?>)</h3>
            </div>
            <div id="revenue-chart" class="w-full"></div>
        </div>

        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h3 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Latest Transactions</h3>
            
            <div class="flow-root">
                <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php if(!empty($transactions)): ?>
                        <?php foreach($transactions as $trx): ?>
                            <li class="py-3 sm:py-4">
                                <div class="flex items-center space-x-4">
                                    <div class="shrink-0">
                                        <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-lg">
                                            <?= strtoupper(substr($trx['name'], 0, 1)) ?>
                                        </div>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-gray-900 dark:text-white">
                                            <?= esc($trx['name']) ?>
                                        </p>
                                        <p class="truncate text-xs text-gray-500 dark:text-gray-400">
                                            <?= $trx['type'] == 'booking' ? 'PC Booking' : 'F&B Order' ?> • <?= date('d M', strtotime($trx['date'])) ?>
                                        </p>
                                    </div>
                                    <div class="inline-flex items-center text-sm font-semibold text-gray-900 dark:text-white">
                                        Rp <?= number_format($trx['total_price'], 0, ',', '.') ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="py-3 text-center text-gray-500 text-sm">Belum ada transaksi hari ini.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Ambil Data dari PHP Controller
    var chartData = <?= !empty($chart_data) ? $chart_data : '[]' ?>; 

    var options = {
        series: [{
            name: "Pendapatan",
            data: chartData,
            color: "#4f46e5", // Indigo-600
        }],
        chart: {
            type: "area", // Ganti ke area biar lebih modern
            height: 320,
            fontFamily: "Inter, sans-serif",
            toolbar: { show: false },
            zoom: { enabled: false }
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: "50%",
                borderRadius: 4,
            },
        },
        dataLabels: { enabled: false },
        stroke: {
            curve: 'smooth',
            width: 2,
        },
        xaxis: {
            categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                style: { colors: "#9ca3af", fontSize: "12px" },
            },
        },
        yaxis: {
            labels: {
                style: { colors: "#9ca3af", fontSize: "12px" },
                formatter: function (value) {
                    if (value >= 1000000) return "Rp " + (value / 1000000).toFixed(1) + "jt";
                    if (value >= 1000) return "Rp " + (value / 1000).toFixed(0) + "rb";
                    return value;
                }
            },
        },
        fill: {
            type: "gradient",
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.2,
                stops: [0, 90, 100]
            }
        },
        grid: {
            show: true,
            borderColor: "#f3f4f6",
            strokeDashArray: 4,
            padding: { left: 10, right: 10, top: 0 },
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return "Rp " + val.toLocaleString("id-ID");
                },
            },
        },
    };

    if (document.getElementById("revenue-chart") && typeof ApexCharts !== 'undefined') {
        var chart = new ApexCharts(document.getElementById("revenue-chart"), options);
        chart.render();
    }
});
</script>

<?= $this->endSection() ?>