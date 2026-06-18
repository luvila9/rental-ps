<?= $this->extend('backend/template/layout-admin') ?>
<?= $this->section('sidebar') ?>
<?= view('backend/template/sidebar') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="w-full p-4 sm:p-6">
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col justify-between dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-between items-start mb-2">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Revenue</p>
                <?php if (isset($perc_revenue)): ?>
                <span class="text-xs font-semibold px-2 py-0.5 rounded flex items-center gap-1
                    <?= $perc_revenue['is_positive'] 
                        ? 'text-green-800 bg-green-100 dark:bg-green-900/30 dark:text-green-400' 
                        : 'text-red-800 bg-red-100 dark:bg-red-900/30 dark:text-red-400' ?>">
                    <?= $perc_revenue['is_positive'] ? '+' : '' ?><?= $perc_revenue['value'] ?>%
                    <i class="fa-solid <?= $perc_revenue['is_positive'] ? 'fa-arrow-up' : 'fa-arrow-down' ?> text-[10px]"></i>
                </span>
                <?php endif; ?>
            </div>
            <div>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-1">Rp <?= number_format($total_revenue ?? 0, 0, ',', '.') ?></h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Vs Bulan Lalu</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col justify-between dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-between items-start mb-2">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">New Users</p>
                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-0.5 rounded dark:bg-green-900/30 dark:text-green-400">
                    +<?= $new_users ?? 0 ?> Bulan ini
                </span>
            </div>
            <div>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-1"><?= $total_users ?? 0 ?></h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Total User Terdaftar</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col justify-between dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-between items-start mb-2">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">F&B Sold</p>
            </div>
            <div>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-1"><?= $products_sold ?? 0 ?> <span class="text-base font-medium text-gray-500">Items</span></h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Transaksi F&B Sukses</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col justify-between dark:bg-gray-800 dark:border-gray-700">
            <div class="flex justify-between items-start mb-2">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Active Bookings</p>
                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-0.5 rounded dark:bg-blue-900/30 dark:text-blue-400">
                    Live
                </span>
            </div>
            <div>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-1 flex items-center gap-3">
                    <?= $active_sessions ?? 0 ?>
                    <?php if(($active_sessions ?? 0) > 0): ?>
                        <span class="flex h-3 w-3 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                        </span>
                    <?php endif; ?>
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">PlayStation Sedang Digunakan</p>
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
                                            <?= $trx['type'] == 'booking' ? 'PS Booking' : 'F&B Order' ?> • <?= date('d M', strtotime($trx['date'])) ?>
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
    var chartData = <?= !empty($chart_data) ? $chart_data : '[]' ?>; 
    var options = {
        series: [{ name: "Pendapatan", data: chartData, color: "#4f46e5" }],
        chart: { type: "area", height: 320, fontFamily: "Inter, sans-serif", toolbar: { show: false }, zoom: { enabled: false } },
        plotOptions: { bar: { horizontal: false, columnWidth: "50%", borderRadius: 4 } },
        dataLabels: { enabled: false }, stroke: { curve: 'smooth', width: 2 },
        xaxis: { categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"], axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { colors: "#9ca3af", fontSize: "12px" } } },
        yaxis: { labels: { style: { colors: "#9ca3af", fontSize: "12px" }, formatter: function (value) { if (value >= 1000000) return "Rp " + (value / 1000000).toFixed(1) + "jt"; if (value >= 1000) return "Rp " + (value / 1000).toFixed(0) + "rb"; return value; } } },
        fill: { type: "gradient", gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.2, stops: [0, 90, 100] } },
        grid: { show: true, borderColor: "#f3f4f6", strokeDashArray: 4, padding: { left: 10, right: 10, top: 0 } },
        tooltip: { y: { formatter: function (val) { return "Rp " + val.toLocaleString("id-ID"); } } },
    };
    if (document.getElementById("revenue-chart") && typeof ApexCharts !== 'undefined') {
        var chart = new ApexCharts(document.getElementById("revenue-chart"), options);
        chart.render();
    }
});
</script>
<?= $this->endSection() ?>