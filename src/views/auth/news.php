<div class="bg-slate-50 min-h-screen pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 mb-12">
            <div class="flex flex-col lg:flex-row justify-between gap-6 items-start lg:items-center">
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mb-4">Tin tức & Tư vấn sức khỏe</h1>
                    <p class="text-slate-600 text-lg max-w-3xl">Cập nhật những bài viết mới nhất về chăm sóc sức khỏe, kiến thức phòng bệnh, và các lời khuyên y tế từ chuyên gia.</p>
                </div>
                <a href="index.php?page=home" class="inline-flex items-center gap-2 text-primary-600 font-bold hover:text-primary-700">
                    <span class="material-symbols-outlined">arrow_back</span>
                    Quay về trang chủ
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <?php
            $articles = [
                ['slug' => '5-thoi-quen-he-tim-mach', 'title' => '5 thói quen giúp bạn bảo vệ hệ tim mạch khỏe mạnh', 'date' => '25 Tháng 5, 2026', 'cat' => 'Tư vấn sức khỏe', 'img' => 'https://images.unsplash.com/photo-1505576399279-565b52d4ac71?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'excerpt' => 'Tìm hiểu những thói quen rất đơn giản nhưng có thể bảo vệ tim mạch và giúp bạn duy trì lối sống lành mạnh.', 'slug_id' => '5-thoi-quen-he-tim-mach'],
                ['slug' => 'dau-hieu-suy-than-man-tinh', 'title' => 'Dấu hiệu nhận biết sớm suy thận mạn tính và cách phòng tránh', 'date' => '22 Tháng 5, 2026', 'cat' => 'Bệnh học', 'img' => 'https://images.unsplash.com/photo-1584308666744-24d5e4a055d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'excerpt' => 'Nhận biết các dấu hiệu sớm của suy thận mạn tính để điều trị kịp thời và phòng tránh các biến chứng nguy hiểm.', 'slug_id' => 'dau-hieu-suy-than-man-tinh'],
                ['slug' => 'tam-quan-trong-kham-suc-khoe', 'title' => 'Tầm quan trọng của việc khám sức khỏe tổng quát định kỳ', 'date' => '18 Tháng 5, 2026', 'cat' => 'Kiến thức y tế', 'img' => 'https://images.unsplash.com/photo-1576091160550-2173ff9e5eb2?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80', 'excerpt' => 'Khám tổng quát định kỳ giúp sớm phát hiện bệnh lý tiềm ẩn và giữ gìn sức khỏe cho cả gia đình.', 'slug_id' => 'tam-quan-trong-kham-suc-khoe'],
            ];
            foreach ($articles as $article):
            ?>
            <a href="index.php?page=news#<?php echo $article['slug_id']; ?>" class="group block bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-lg transition-all">
                <div class="h-52 overflow-hidden">
                    <img src="<?php echo $article['img']; ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs font-semibold text-slate-500 mb-4">
                        <span class="text-primary-600 bg-primary-50 px-2 py-1 rounded-full uppercase tracking-wider"><?php echo $article['cat']; ?></span>
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">calendar_month</span> <?php echo $article['date']; ?></span>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900 mb-3 line-clamp-2"><?php echo $article['title']; ?></h2>
                    <p class="text-slate-600 text-sm mb-6 line-clamp-3"><?php echo $article['excerpt']; ?></p>
                    <span class="inline-flex items-center gap-1 text-sm font-semibold text-primary-600">Xem bài viết <span class="material-symbols-outlined text-sm">arrow_forward</span></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

        <?php foreach ($articles as $article): ?>
        <section id="<?php echo $article['slug_id']; ?>" class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8 mb-10 scroll-mt-28">
            <div class="mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-[0.24em] text-primary-600 mb-3"><?php echo $article['cat']; ?></div>
                        <h2 class="text-3xl font-bold text-slate-900 mb-3"><?php echo $article['title']; ?></h2>
                        <p class="text-sm text-slate-500"><?php echo $article['date']; ?></p>
                    </div>
                    <div class="w-full sm:w-auto max-w-xs">
                        <img src="<?php echo $article['img']; ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="rounded-3xl w-full object-cover h-52">
                    </div>
                </div>
            </div>
            <div class="space-y-5 text-slate-600 leading-relaxed text-sm">
                <?php if ($article['slug'] === '5-thoi-quen-he-tim-mach'): ?>
                    <p>Hệ tim mạch đóng vai trò chủ đạo trong việc cung cấp oxy và dưỡng chất cho toàn bộ cơ thể. Duy trì những thói quen lành mạnh giúp giảm nguy cơ bệnh tim, đột quỵ và huyết áp cao.</p>
                    <p>Những thói quen quan trọng bao gồm: tập thể dục đều đặn, ăn uống cân bằng, kiểm soát căng thẳng, ngủ đủ giấc và theo dõi huyết áp định kỳ. Kết hợp các yếu tố này sẽ bảo vệ trái tim của bạn trong dài hạn.</p>
                    <p>Đối với mỗi người, việc bắt đầu từ những thay đổi nhỏ như giảm muối, uống đủ nước và tránh thuốc lá đã là bước tiến lớn. Nếu gặp dấu hiệu mệt mỏi, khó thở hoặc đau ngực, bạn nên thăm khám ngay để được bác sĩ chuyên khoa tư vấn.</p>
                <?php elseif ($article['slug'] === 'dau-hieu-suy-than-man-tinh'): ?>
                    <p>Suy thận mạn tính thường tiến triển âm thầm trong nhiều năm. Người bệnh có thể gặp các dấu hiệu như mệt mỏi, phù chân, tiểu nhiều về đêm, và da xanh xao.</p>
                    <p>Phòng tránh suy thận mạn tính dựa trên việc kiểm soát bệnh nền như tiểu đường, tăng huyết áp, hạn chế dùng thuốc độc thận và duy trì thói quen ăn uống lành mạnh. Khám thận định kỳ giúp phát hiện sớm và can thiệp kịp thời.</p>
                    <p>Nếu bạn có tiền sử bệnh thận trong gia đình hoặc đang dùng thuốc dài ngày, hãy chủ động kiểm tra chức năng thận và trao đổi với bác sĩ về biện pháp giảm thiểu nguy cơ.</p>
                <?php elseif ($article['slug'] === 'tam-quan-trong-kham-suc-khoe'): ?>
                    <p>Khám sức khỏe tổng quát định kỳ là cách tốt nhất để phát hiện các vấn đề sức khỏe khi còn chưa có triệu chứng rõ ràng. Bài kiểm tra này bao gồm đo huyết áp, xét nghiệm máu, kiểm tra cholesterol và khám lâm sàng toàn diện.</p>
                    <p>Thói quen khám định kỳ giúp bạn nắm rõ tình trạng hiện tại, xây dựng kế hoạch phòng bệnh và điều chỉnh lối sống đúng đắn. Đặc biệt người lớn tuổi, nhân viên văn phòng và người có bệnh mãn tính nên ưu tiên khám sức khỏe 6-12 tháng một lần.</p>
                    <p>Khi phát hiện sớm, nhiều bệnh lý có thể được kiểm soát hiệu quả hơn. Đây là cách đơn giản nhưng rất quan trọng để bảo vệ sức khỏe cá nhân và gia đình.</p>
                <?php endif; ?>
            </div>
        </section>
        <?php endforeach; ?>
    </div>
</div>
