<?php
$code = isset($_GET['code']) ? $_GET['code'] : '';
$packages = [
    'general' => [
        'title' => 'Khám Tổng quát Toàn diện',
        'price' => '3500000',
        'items' => ['Khám lâm sàng', 'Xét nghiệm máu cơ bản', 'Siêu âm bụng', 'Khám chuyên khoa'],
        'desc' => 'Đánh giá toàn diện chức năng cơ quan trong cơ thể, phù hợp cho kiểm tra sức khỏe định kỳ.'
    ],
    'cardio' => [
        'title' => 'Tầm soát Bệnh lý Tim mạch',
        'price' => '2200000',
        'items' => ['ECG', 'Siêu âm tim', 'Khám tim mạch chuyên sâu'],
        'desc' => 'Kiểm tra chuyên sâu hệ tim mạch, giúp phát hiện sớm các rủi ro về tim.'
    ]
];

if (!isset($packages[$code])) {
    echo '<div class="p-8">Gói khám không tồn tại. <a href="index.php?page=packages">Quay lại danh sách gói khám</a></div>';
    return;
}
$p = $packages[$code];
?>
<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-white border-b border-slate-200 py-6 mb-8 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-slate-800"><?php echo $p['title']; ?></h1>
            <p class="text-slate-500 text-sm mt-1"><?php echo $p['desc']; ?></p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-start gap-6">
                <div class="flex-1">
                    <h2 class="text-xl font-bold text-slate-800 mb-3"><?php echo $p['title']; ?></h2>
                    <p class="text-slate-600 mb-4"><?php echo $p['desc']; ?></p>
                    <ul class="list-disc pl-5 text-slate-700 mb-4">
                        <?php foreach ($p['items'] as $it): ?>
                        <li class="mb-1"><?php echo $it; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="text-2xl font-bold text-primary-600 mb-4"><?php echo number_format((float)$p['price'],0,',','.'); ?> VNĐ</div>
                    <div class="flex gap-3">
                        <a href="index.php?page=dat-lich&package=<?php echo $code; ?>" class="px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-semibold">Chọn gói và đặt lịch</a>
                        <a href="index.php?page=services#goi-chuyen-sau" class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-semibold">Quay lại</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
