<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-white border-b border-slate-200 py-6 mb-8 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-slate-800">Tất cả gói khám</h1>
            <p class="text-slate-500 text-sm mt-1">Chọn gói khám phù hợp và đăng ký trực tuyến</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="space-y-4">
            <?php
            $packages = [
                'general' => [
                    'title' => 'Khám Tổng quát Toàn diện',
                    'price' => '3.500.000',
                    'summary' => 'Đánh giá toàn diện chức năng cơ quan trong cơ thể, phát hiện sớm các nguy cơ bệnh lý tiềm ẩn. Phù hợp cho kiểm tra sức khỏe định kỳ hàng năm.',
                    'icon' => 'health_and_safety',
                    'color' => 'blue',
                    'features' => ['25 danh mục khám', 'Trả kết quả trong ngày'],
                    'hot' => true
                ],
                'cardio' => [
                    'title' => 'Tầm soát Bệnh lý Tim mạch',
                    'price' => '2.200.000',
                    'summary' => 'Kiểm tra chuyên sâu hệ tim mạch, đo điện tim đồ, siêu âm tim. Giúp phát hiện sớm các dấu hiệu nguy hiểm về đột quỵ, nhồi máu cơ tim.',
                    'icon' => 'cardiology',
                    'color' => 'teal',
                    'features' => ['12 danh mục khám', 'Chuyên gia đầu ngành'],
                    'hot' => false
                ],
            ];

            foreach ($packages as $code => $p): ?>
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
                <?php if ($p['hot']): ?>
                <div class="absolute top-0 right-0 bg-rose-500 text-white text-xs font-bold px-3 py-1 rounded-bl-lg">HOT</div>
                <?php endif; ?>
                <div class="flex flex-col md:flex-row gap-6 items-start md:items-center">
                    <div class="w-16 h-16 rounded-2xl bg-<?php echo $p['color']; ?>-50 text-<?php echo $p['color']; ?>-600 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-3xl"><?php echo $p['icon']; ?></span>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-xl font-bold text-slate-800 mb-2"><a href="index.php?page=package&code=<?php echo $code; ?>" class="hover:underline"><?php echo $p['title']; ?></a></h4>
                        <p class="text-slate-500 text-sm mb-4 line-clamp-2"><?php echo $p['summary']; ?></p>
                        <ul class="flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium text-slate-600">
                            <?php foreach ($p['features'] as $feature): ?>
                            <li class="flex items-center gap-1.5"><span class="material-symbols-outlined text-green-500 text-[18px]">check_circle</span> <?php echo $feature; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="w-full md:w-auto md:min-w-[180px] bg-slate-50 p-4 rounded-xl border border-slate-100 flex flex-col items-center justify-center shrink-0">
                        <div class="text-2xl font-bold text-blue-600 mb-3"><?php echo $p['price']; ?> <span class="text-base font-semibold">VNĐ</span></div>
                        <button onclick="openPaymentModal('<?php echo $p['title']; ?>', '<?php echo $p['price']; ?>')" class="w-full py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                            Đăng ký gói
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Modal Thanh Toán Gói Khám -->
<div id="payment-modal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(15,23,42,0.75); align-items: center; justify-content: center; padding: 16px;">
    <div style="background: white; border-radius: 24px; width: 100%; max-width: 480px; max-height: 90vh; overflow-y: auto; box-shadow: 0 25px 50px rgba(0,0,0,0.25);">
        <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #f8fafc;">
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">Thanh toán hóa đơn</h3>
            <button onclick="closePaymentModal()" style="background: transparent; border: none; font-size: 20px; color: #64748b; cursor: pointer; padding: 4px; border-radius: 8px; display: flex; align-items: center; justify-content: center;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='transparent'">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        
        <div id="payment-content" style="padding: 24px;">
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; margin-bottom: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <span class="material-symbols-outlined text-blue-600" style="background: #eff6ff; padding: 8px; border-radius: 10px;">receipt_long</span>
                    <p style="margin: 0; font-size: 14px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Hóa đơn đăng ký</p>
                </div>
                <h4 id="modal-package-title" style="margin: 0 0 16px; font-size: 20px; font-weight: 700; color: #0f172a;">Tên gói khám</h4>
                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 2px dashed #e2e8f0; padding-top: 16px;">
                    <span style="font-weight: 600; color: #475569; font-size: 16px;">Tổng thanh toán:</span>
                    <span id="modal-package-price" style="font-weight: 800; color: #2563eb; font-size: 22px;">0 VNĐ</span>
                </div>
            </div>
            
            <div style="margin-bottom: 28px;">
                <p style="margin: 0 0 12px; font-weight: 600; color: #334155; font-size: 15px;">Phương thức thanh toán</p>
                <div style="display: flex; gap: 12px;">
                    <label id="lbl-transfer" style="flex: 1; border: 2px solid #3b82f6; border-radius: 12px; padding: 16px 12px; text-align: center; cursor: pointer; background: #eff6ff; transition: all 0.2s;" onclick="selectPaymentMethod('transfer')">
                        <input type="radio" name="payment_method" value="transfer" checked style="display: none;">
                        <span class="material-symbols-outlined" style="display: block; margin-bottom: 8px; color: #3b82f6; font-size: 28px;">account_balance</span>
                        <span style="font-size: 14px; font-weight: 600; color: #1e3a8a;">Chuyển khoản</span>
                    </label>
                    <label id="lbl-cash" style="flex: 1; border: 2px solid #e2e8f0; border-radius: 12px; padding: 16px 12px; text-align: center; cursor: pointer; transition: all 0.2s;" onclick="selectPaymentMethod('cash')" onmouseover="if(this.style.borderColor!=='rgb(59, 130, 246)' && this.style.borderColor!=='#3b82f6') this.style.borderColor='#cbd5e1'" onmouseout="if(this.style.borderColor!=='rgb(59, 130, 246)' && this.style.borderColor!=='#3b82f6') this.style.borderColor='#e2e8f0'">
                        <input type="radio" name="payment_method" value="cash" style="display: none;">
                        <span class="material-symbols-outlined" style="display: block; margin-bottom: 8px; color: #64748b; font-size: 28px;">payments</span>
                        <span style="font-size: 14px; font-weight: 600; color: #475569;">Tiền mặt</span>
                    </label>
                </div>
            </div>
            
            <div id="transfer-details" style="display: block; margin-bottom: 24px; text-align: center; background: #f8fafc; padding: 20px; border-radius: 16px; border: 1px solid #e2e8f0;">
                <p style="margin: 0 0 16px; font-size: 15px; font-weight: 600; color: #334155;">Quét mã QR để thanh toán</p>
                <img id="qr-code-img" src="" alt="QR Code" style="width: 280px; height: auto; margin: 0 auto 12px; display: block; border: 1px solid #e2e8f0; border-radius: 12px;">
                <div style="font-size: 13px; color: #64748b; margin-top: 8px;">
                    Số tiền: <strong id="qr-amount-text" style="color: #2563eb; font-size: 15px;">0 VNĐ</strong>
                </div>
            </div>
            
            <div id="cash-details" style="display: none; margin-bottom: 24px; padding: 20px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 16px; text-align: center;">
                <span class="material-symbols-outlined" style="font-size: 40px; color: #d97706; margin-bottom: 12px;">info</span>
                <p style="margin: 0; font-size: 15px; font-weight: 600; color: #92400e; line-height: 1.5;">Vui lòng chuẩn bị sẵn tiền mặt và thanh toán tại quầy lễ tân khi đến khám.</p>
            </div>
            
            <button id="btn-process-payment" onclick="processPayment()" style="width: 100%; padding: 16px; background: #2563eb; color: white; border: none; border-radius: 14px; font-size: 16px; font-weight: 700; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">
                Xác nhận thanh toán
            </button>
        </div>
        
        <div id="payment-success" style="display: none; padding: 48px 24px; text-align: center;">
            <div style="width: 80px; height: 80px; background: #dcfce7; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 0 0 10px #f0fdf4;">
                <span class="material-symbols-outlined" style="font-size: 40px; color: #16a34a;">check_circle</span>
            </div>
            <h3 style="margin: 0 0 12px; font-size: 24px; font-weight: 800; color: #15803d;">Thanh toán thành công!</h3>
            <p style="margin: 0 0 32px; color: #475569; font-size: 15px; line-height: 1.6;">Gói <strong id="success-package-title" style="color: #0f172a;">...</strong> đã được đăng ký. Vui lòng kiểm tra tin nhắn điện thoại để xem hướng dẫn tiếp theo.</p>
            <button onclick="closePaymentModal()" style="width: 100%; padding: 14px; background: #f1f5f9; color: #334155; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                Đóng
            </button>
        </div>
    </div>
</div>

<script>
    function openPaymentModal(title, price) {
        document.getElementById('modal-package-title').innerText = title;
        document.getElementById('success-package-title').innerText = title;
        document.getElementById('modal-package-price').innerText = price + ' VNĐ';
        
        // Convert price "3.500.000" to "3500000"
        const priceInt = price.replace(/\./g, '');
        const titleUrl = encodeURIComponent("Thanh toan " + title);
        document.getElementById('qr-code-img').src = `https://img.vietqr.io/image/mbbank-0779581688-print.png?amount=${priceInt}&addInfo=${titleUrl}&accountName=TRAN%20NGOC%20CUONG`;
        document.getElementById('qr-amount-text').innerText = price + ' VNĐ';
        
        document.getElementById('payment-content').style.display = 'block';
        document.getElementById('payment-success').style.display = 'none';
        
        // Select transfer method by default
        selectPaymentMethod('transfer');
        
        const modal = document.getElementById('payment-modal');
        modal.style.display = 'flex';
        // Add minimal animation
        modal.querySelector('div').style.transform = 'scale(0.95)';
        modal.querySelector('div').style.opacity = '0';
        modal.querySelector('div').style.transition = 'all 0.2s ease-out';
        
        setTimeout(() => {
            modal.querySelector('div').style.transform = 'scale(1)';
            modal.querySelector('div').style.opacity = '1';
        }, 10);
    }
    
    function closePaymentModal() {
        const modal = document.getElementById('payment-modal');
        modal.querySelector('div').style.transform = 'scale(0.95)';
        modal.querySelector('div').style.opacity = '0';
        
        setTimeout(() => {
            modal.style.display = 'none';
        }, 200);
    }
    
    function processPayment() {
        const btn = document.getElementById('btn-process-payment');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<span class="material-symbols-outlined" style="animation: spin 1s linear infinite; font-size: 20px; vertical-align: middle;">sync</span> Đang xử lý...';
        btn.style.opacity = '0.8';
        btn.disabled = true;
        
        setTimeout(() => {
            document.getElementById('payment-content').style.display = 'none';
            document.getElementById('payment-success').style.display = 'block';
            
            // Reset button state for next time
            btn.innerHTML = originalText;
            btn.style.opacity = '1';
            btn.disabled = false;
        }, 1200);
    }
    
    function selectPaymentMethod(method) {
        const lblTransfer = document.getElementById('lbl-transfer');
        const lblCash = document.getElementById('lbl-cash');
        const transferDetails = document.getElementById('transfer-details');
        const cashDetails = document.getElementById('cash-details');
        
        if (method === 'transfer') {
            lblTransfer.style.borderColor = '#3b82f6';
            lblTransfer.style.background = '#eff6ff';
            lblTransfer.querySelector('.material-symbols-outlined').style.color = '#3b82f6';
            lblTransfer.querySelector('span:last-child').style.color = '#1e3a8a';
            
            lblCash.style.borderColor = '#e2e8f0';
            lblCash.style.background = 'transparent';
            lblCash.querySelector('.material-symbols-outlined').style.color = '#64748b';
            lblCash.querySelector('span:last-child').style.color = '#475569';
            
            transferDetails.style.display = 'block';
            cashDetails.style.display = 'none';
        } else {
            lblCash.style.borderColor = '#3b82f6';
            lblCash.style.background = '#eff6ff';
            lblCash.querySelector('.material-symbols-outlined').style.color = '#3b82f6';
            lblCash.querySelector('span:last-child').style.color = '#1e3a8a';
            
            lblTransfer.style.borderColor = '#e2e8f0';
            lblTransfer.style.background = 'transparent';
            lblTransfer.querySelector('.material-symbols-outlined').style.color = '#64748b';
            lblTransfer.querySelector('span:last-child').style.color = '#475569';
            
            transferDetails.style.display = 'none';
            cashDetails.style.display = 'block';
        }
    }
    
    // Add CSS keyframes for spinning animation
    const style = document.createElement('style');
    style.innerHTML = `
        @keyframes spin { 100% { transform: rotate(360deg); } }
    `;
    document.head.appendChild(style);
</script>
