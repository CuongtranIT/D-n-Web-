<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=403.php");
    exit(); 
}
?>
<link rel="stylesheet" href="public/assets/css/BenhNhan/dat-lich.css">

<div class="dl-container">
    <button>
        <a href="index.php?page=home" class="btn-profile--dark">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
    </button>
    <div class="dl-header-box">
        <div class="header-info">
            <h1>Đặt lịch khám bệnh</h1>
            <p>Mô tả vấn đề sức khỏe và xác nhận — chúng tôi sẽ sắp xếp bác sĩ phù hợp cho bạn.</p>
        </div>
        <div class="tab-navigation">
            <button class="tab-btn active" id="tab-pk" onclick="switchView('pk')">
                Phiếu khám của tôi
            </button>
            <button class="tab-btn" id="tab-form" onclick="switchView('form')">
                Đặt lịch mới
            </button>
        </div>
    </div>

    <section class="dl-card" id="appointment-pk-section">
        <div class="card-header">
            <h2>
                <span class="material-symbols-outlined text-blue">receipt_long</span>
                Danh sách phiếu khám đã hẹn
            </h2>
            <span class="counter-badge" id="pk-counter">0 phiếu</span>
        </div>
        <div id="pk-list-container">
            <div style="padding:32px 0; text-align:center; color:#94a3b8;">Đang tải danh sách phiếu khám...</div>
        </div>
        <div id="my-purchases-container" style="margin-top:18px;">
            <h3 style="margin:0 0 8px 0;font-size:16px;color:#0f172a;">Gói đã mua của tôi</h3>
            <div id="purchases-list" style="background:#fff;padding:12px;border-radius:8px;border:1px solid #e6eef6; min-height:48px;">Đang tải...</div>
        </div>
    </section>

    <section class="dl-card hidden" id="booking-form-section">
        <div class="dl-card-body-form">

            <!-- Package preview (shown when ?package=code provided) -->
            <div id="selected-package-banner" class="mb-6 hidden"></div>

            <div class="wz-stepper" id="wz-stepper">
                <div class="wz-step active" id="wz-step-1">
                    <div class="wz-circle">
                        <span class="wz-num">1</span>
                        <span class="material-symbols-outlined wz-tick" style="font-size:18px;">check</span>
                    </div>
                    <span class="wz-label">Nhập vấn đề sức khỏe</span>
                </div>
                <div class="wz-connector" id="wz-conn-1"></div>
                <div class="wz-step" id="wz-step-2">
                    <div class="wz-circle">
                        <span class="wz-num">2</span>
                        <span class="material-symbols-outlined wz-tick" style="font-size:18px;">check</span>
                    </div>
                    <span class="wz-label">Xác nhận đặt lịch</span>
                </div>
            </div>

            <div class="wz-current-title" id="wz-current-title">Mô tả vấn đề sức khỏe của bạn</div>

            <div class="wizard-content-wrapper">

                <div id="step-1-content">
                    <div class="health-input-area">
                        <label for="health-issue">
                            <span class="material-symbols-outlined" style="color:#0284c7;">healing</span>
                            Mô tả vấn đề sức khỏe / triệu chứng:
                        </label>
                        <textarea 
                            class="dl-textarea" 
                            id="health-issue" 
                            rows="5" 
                            maxlength="500"
                            placeholder="Ví dụ: Tôi bị đau đầu liên tục 3 ngày nay, kèm theo sốt nhẹ và mệt mỏi. Đã uống thuốc hạ sốt nhưng không đỡ nhiều..."
                            oninput="updateCharCounter(this)"
                        ></textarea>
                        <div class="char-counter" id="char-counter">0 / 500 ký tự</div>
                        <div class="health-hint">
                            <span class="material-symbols-outlined">info</span>
                            Mô tả càng chi tiết giúp bác sĩ chuẩn bị tốt hơn cho buổi khám của bạn.
                        </div>
                    </div>
                </div>

                <div class="hidden" id="step-2-content">
                    <div class="confirm-box-dl">
                        <div class="confirm-row" style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:10px 14px; margin-bottom:4px;">
                            <span class="lbl" style="color:#166534;">
                                <span class="material-symbols-outlined" style="font-size:16px;vertical-align:middle;margin-right:4px;">check_circle</span>
                                Thông tin được xác nhận
                            </span>
                        </div>
                        <div class="confirm-row" style="margin-top:12px;">
                            <span class="lbl">Ngày đặt lịch:</span>
                            <span class="val highlight" id="confirm-date">-</span>
                        </div>
                        <div class="confirm-row">
                            <span class="lbl">Trạng thái:</span>
                            <span class="val" style="color:#0284c7; font-weight:600;">Chờ phân công bác sĩ</span>
                        </div>
                        <div class="confirm-note-block" style="margin-top:12px;">
                            <span class="lbl-block">Vấn đề sức khỏe khai báo:</span>
                            <p class="note-p-preview" id="confirm-health-issue">-</p>
                        </div>
                        <div style="background:#f0f9ff; border:1px solid #bae6fd; border-radius:8px; padding:10px 14px; margin-top:12px; font-size:12px; color:#0369a1; display:flex; align-items:flex-start; gap:8px;">
                            <span class="material-symbols-outlined" style="font-size:16px;flex-shrink:0;margin-top:1px;">info</span>
                            <span>Sau khi xác nhận, phòng khám sẽ tự động tạo phiếu khám và phân công bác sĩ phù hợp với tình trạng của bạn.</span>
                        </div>
                    </div>
                </div>

            </div>

            <div class="wizard-footer-actions">
                <button class="btn-nav-action prev hidden" id="prev-btn" onclick="prevStep()">
                    <span class="material-symbols-outlined">arrow_back</span> Quay lại
                </button>
                <button class="btn-nav-action next hidden" id="next-btn" onclick="nextStep()">
                    Xem lại & Xác nhận <span class="material-symbols-outlined">arrow_forward</span>
                </button>
                <button class="btn-nav-action submit hidden" id="submit-btn" onclick="completeBooking()">
                    <span class="material-symbols-outlined">check_circle</span> Xác nhận đặt lịch
                </button>
            </div>

        </div>
    </section>
</div>

<div class="dl-modal-backdrop hidden" id="success-modal">
    <div class="dl-modal-box" style="max-width: 480px;">
        <div class="modal-header">
            <h3>
                <span class="material-symbols-outlined" style="color:#16a34a;" id="success-modal-icon">check_circle</span> 
                <span id="success-modal-title">Đặt lịch thành công!</span>
            </h3>
            <button class="modal-close-btn" onclick="closeModal()"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="modal-body" style="padding: 4px 0 0;">
            <div id="phieu-kham-result-area"></div>
        </div>
        <div class="modal-footer">
            <button class="btn-modal secondary hidden" id="btn-go-pk" onclick="switchView('pk'); closeModal();">
                <span class="material-symbols-outlined" style="font-size:16px;vertical-align:middle;">receipt_long</span>
                Xem tất cả phiếu khám
            </button>
            <button class="btn-modal primary" onclick="closeModal()">Đóng</button>
        </div>
    </div>
</div>

<div class="dl-modal-backdrop hidden" id="simple-success-modal">
    <div class="dl-modal-box size-small">
        <div class="success-modal-layout">
            <div class="success-icon-circle">
                <span class="material-symbols-outlined" style="font-size: 24px; font-weight: bold;">check_circle</span>
            </div>
            <h3 id="simple-modal-title">Thành công!</h3>
            <p id="simple-modal-message">Yêu cầu đã được xử lý thành công.</p>
            <button class="btn-success-close" onclick="closeSimpleModal()">Đóng thông báo</button>
        </div>
    </div>
</div>

<script>
// =========================================================================
// BIẾN TRẠNG THÁI TOÀN CỤC
// =========================================================================
let currentStep = 1;
let allPhieuKham = [];

// Danh sách gói có sẵn (phù hợp với pages/packages.php và pages/package.php)
const packagesMap = {
    general: {
        code: 'general',
        title: 'Khám Tổng quát Toàn diện',
        price: 3500000,
        summary: 'Đánh giá toàn diện chức năng cơ quan, phát hiện sớm các nguy cơ bệnh lý.'
    },
    cardio: {
        code: 'cardio',
        title: 'Tầm soát Bệnh lý Tim mạch',
        price: 2200000,
        summary: 'Kiểm tra chuyên sâu hệ tim mạch, ECG, siêu âm tim.'
    }
};

function renderSelectedPackage(code) {
    const banner = document.getElementById('selected-package-banner');
    if (!code || !packagesMap[code]) { banner.classList.add('hidden'); return; }
    const p = packagesMap[code];
    banner.innerHTML = `
        <div class="bg-white border border-slate-200 rounded-2xl p-4 flex items-center justify-between">
            <div>
                <div class="text-sm text-slate-500">Gói đã chọn</div>
                <div class="text-lg font-bold text-slate-800">${p.title}</div>
                <div class="text-sm text-slate-600 mt-1">${p.summary}</div>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-primary-600 mb-3">${Number(p.price).toLocaleString()} VNĐ</div>
                <div style="margin-bottom:8px;">
                    <label style="font-size:12px;color:#334155;margin-right:8px;">Phương thức thanh toán:</label>
                    <select id="purchase-payment-method" style="padding:6px;border-radius:6px;border:1px solid #c7d2fe;">
                        <option value="1">Tiền mặt</option>
                        <option value="2">Chuyển khoản</option>
                        <option value="3">QR/Thanh toán nhanh</option>
                    </select>
                </div>
                <div class="flex gap-2 justify-end">
                    <button onclick="window.location.href='index.php?page=package&code=${p.code}'" class="px-4 py-2 bg-white border rounded-lg">Xem chi tiết</button>
                    <button id="buy-package-btn" onclick="buyPackage('${p.code}')" class="px-4 py-2 bg-primary-600 text-white rounded-lg">Mua gói</button>
                </div>
            </div>
        </div>
    `;
    banner.classList.remove('hidden');
    // store selected package globally for booking submission
    window.selectedPackageCode = code;
}

function buyPackage(code) {
    if (!code || !packagesMap[code]) { showAlert('Gói khám không hợp lệ.'); return; }
    const btn = document.getElementById('buy-package-btn');
    if (btn) { btn.disabled = true; btn.innerText = 'Đang xử lý...'; }

    const paymentSelect = document.getElementById('purchase-payment-method');
    const paymentMethod = paymentSelect ? paymentSelect.value : '';

    fetch('src/api/buyPackage.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ package: code, payment_method: paymentMethod })
    })
    .then(r => r.json())
    .then(res => {
        if (btn) { btn.disabled = false; btn.innerText = 'Mua gói'; }
        if (res.status === 'success') {
            showSimpleSuccess('Mua gói thành công', 'Bạn đã mua gói khám đó thành công');
            // optionally disable buy button to prevent duplicate
            if (btn) { btn.disabled = true; btn.innerText = 'Đã mua'; }
            // reload purchases list to show invoice and print button
            loadMyPurchases();
        } else {
            showAlert(res.message || 'Mua gói thất bại');
        }
    })
    .catch(err => {
        if (btn) { btn.disabled = false; btn.innerText = 'Mua gói'; }
        showAlert('Lỗi khi mua gói: ' + err.message);
    });
}

// =========================================================================
// KHỞI TẠO
// =========================================================================
document.addEventListener("DOMContentLoaded", function() {
    // If a package is provided in the URL, open booking form and prefill
    const params = new URLSearchParams(window.location.search);
    const pkg = params.get('package') || params.get('packageCode') || params.get('code');
    if (pkg) {
        switchView('form');
        renderSelectedPackage(pkg);
    } else {
        switchView('pk');
    }
    // always load purchases when page loads
    loadMyPurchases();
});

// =========================================================================
// CHUYỂN TAB
// =========================================================================
function switchView(view) {
    const tabs    = { pk: 'tab-pk', form: 'tab-form' };
    const sections = {
        pk:   'appointment-pk-section',
        form: 'booking-form-section'
    };

    Object.keys(tabs).forEach(k => {
        document.getElementById(tabs[k]).className = (k === view) ? 'tab-btn active' : 'tab-btn';
        document.getElementById(sections[k]).classList.toggle('hidden', k !== view);
    });

    if (view === 'form') { resetForm(); }
    if (view === 'pk')   { loadMyPhieuKham(); }
}

// =========================================================================
// TIỆN ÍCH
// =========================================================================
function getTodayString() {
    const now = new Date();
    return `${now.getFullYear()}-${String(now.getMonth()+1).padStart(2,'0')}-${String(now.getDate()).padStart(2,'0')}`;
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    return dateStr.split('-').reverse().join('/');
}

function updateCharCounter(el) {
    const len  = el.value.length;
    const counter = document.getElementById('char-counter');
    counter.textContent = `${len} / 500 ký tự`;
    counter.className = len > 450 ? 'char-counter warn' : 'char-counter';

    const trimmed = el.value.trim();
    const nextBtn = document.getElementById('next-btn');
    if (trimmed.length >= 10) {
        nextBtn.classList.remove('hidden');
    } else {
        nextBtn.classList.add('hidden');
    }
}

// =========================================================================
// LOAD PHIẾU KHÁM
// =========================================================================
function loadMyPhieuKham() {
    const container = document.getElementById('pk-list-container');
    container.innerHTML = '<div style="padding:24px 0; text-align:center; color:#94a3b8;">Đang tải danh sách phiếu khám...</div>';

    // Patient view: fetch phieu kham for currently logged-in patient (full history)
    fetch('src/api/lichHen.php?action=get_my_phieu_kham')
        .then(r => r.json())
        .then(res => {
            console.log('get_my_phieu_kham response:', res);
            if (res.status !== 'success' || !res.data || res.data.length === 0) {
                allPhieuKham = [];
                document.getElementById('pk-counter').innerText = '0 phiếu';
                container.innerHTML = '<div style="padding:32px 0; text-align:center; color:#94a3b8; font-weight:500;">Bạn chưa có phiếu khám nào.</div>';
                return;
            }
            
            allPhieuKham = res.data;
            document.getElementById('pk-counter').innerText = `${res.data.length} phiếu`;
            
            let html = `<table class="pk-history-table">
                <thead><tr>
                    <th>Mã phiếu</th>
                    <th>STT</th>
                    <th>Ngày đặt</th>
                    <th>Giờ tiếp nhận</th>
                    <th>Trạng thái</th>
                    <th>Lý do khám</th>
                    <th style="text-align:center;">Thao tác</th>
                </tr></thead><tbody>`;
                
            res.data.forEach(pk => {
                const lyDoKhamS = pk.LyDoKham
                    ? (pk.LyDoKham.length > 30 ? pk.LyDoKham.substring(0,30) + '...' : pk.LyDoKham)
                    : '<span style="color:#94a3b8;font-style:italic;">-</span>';
                
                let badgeClass = 'status-badge pending';
                if (pk.MaTrangThai == 3) badgeClass = 'status-badge success';
                if (pk.MaTrangThai == 4) badgeClass = 'status-badge canceled';

                html += `<tr>
                    <td style="font-weight:700;color:#c2410c;">${pk.MaPhieuKhamCode}</td>
                    <td style="font-weight:800;font-size:18px;color:#0284c7;">${pk.STT || '-'}</td>
                    <td>${pk.NgayTao}</td>
                    <td>${pk.GioTiepNhan ? pk.GioTiepNhan.substring(0,5) : '-'}</td>
                    <td><span class="${badgeClass}">${pk.TenTrangThai || 'Chờ phân công'}</span></td>
                    <td>${lyDoKhamS}</td>
                    <td style="text-align:center;">
                        <button class="btn-action-view-pk" onclick="viewPhieuKhamDetail('${pk.MaPhieuKhamCode}')">
                            <span class="material-symbols-outlined" style="font-size:14px;">visibility</span> Chi tiết
                        </button>
                    </td>
                </tr>`;
            });
            html += '</tbody></table>';
            container.innerHTML = html;
        })
        .catch(() => {
            container.innerHTML = '<div style="padding:32px 0;text-align:center;color:#dc2626;">Không thể tải dữ liệu phiếu khám.</div>';
        });
}

function loadMyPurchases() {
    const el = document.getElementById('purchases-list');
    if (!el) return;
    el.innerHTML = 'Đang tải...';
    fetch('src/api/getPurchases.php')
        .then(r => r.json())
        .then(res => {
            if (res.status !== 'success' || !res.data || res.data.length === 0) {
                el.innerHTML = '<div style="color:#64748b">Bạn chưa mua gói khám nào.</div>';
                return;
            }
            let html = '<ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:8px;">';
            res.data.forEach(row => {
                html += `<li style="display:flex;justify-content:space-between;align-items:center;padding:8px;border-radius:6px;border:1px solid #eef2ff;background:#fff;">
                    <div>
                        <div style="font-weight:700;color:#0f172a;">${row.title || row.package_code}</div>
                        <div style="font-size:13px;color:#64748b">Mua: ${new Date(row.created_at).toLocaleString()}</div>
                    </div>
                    <div style="text-align:right">
                        <div style="font-weight:800;color:#0369a1">${Number(row.price).toLocaleString()} VNĐ</div>
                                    ${row.SoHoaDon ? `<div style="font-size:12px;color:#64748b">HĐ: ${row.SoHoaDon}</div>` : ''}
                                    ${row.payment_status ? `<div style="font-size:12px;margin-top:6px;"><span style="padding:4px 8px;border-radius:6px;background:${row.payment_status==='PAID'? '#dcfce7':'#fef3c7'};color:${row.payment_status==='PAID'? '#166534':'#92400e'};font-weight:600;">${row.payment_status}</span></div>` : ''}
                                    ${row.MaHoaDon ? `<div style="margin-top:6px;"><a class="btn-small" href="index.php?page=invoice&purchase_id=${row.id}" target="_blank">Mở hóa đơn</a></div>` : ''}
                    </div>
                </li>`;
            });
            html += '</ul>';
            el.innerHTML = html;
        })
        .catch(() => { el.innerHTML = '<div style="color:#dc2626">Không thể tải dữ liệu mua hàng.</div>'; });
}

function viewPurchaseInvoice(purchaseId) {
    if (!purchaseId) { showAlert('Không xác định giao dịch'); return; }
    fetch('src/api/getInvoicePurchase.php?purchase_id=' + purchaseId)
        .then(r => r.json())
        .then(res => {
            if (res.status !== 'success') { showAlert(res.message || 'Không tìm thấy hóa đơn'); return; }
            const d = res.data;
            const amount = d.TongThanhToan || d.purchase_price || 0;
            const html = `
                <div style="padding:12px; max-width:520px;">
                    <h3 style="margin:0 0 8px 0;">Hóa đơn giao dịch</h3>
                    <div style="font-size:13px;color:#475569;margin-bottom:6px;">Số hóa đơn: <strong>${d.SoHoaDon || ''}</strong></div>
                    <div style="display:flex;justify-content:space-between;padding:6px 0;border-top:1px solid #e6eef6;border-bottom:1px solid #e6eef6;">
                        <div>Gói khám</div>
                        <div style="font-weight:700">${d.title || d.package_code}</div>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:6px 0;">
                        <div>Thành tiền</div>
                        <div style="font-weight:700;color:#0369a1">${Number(amount).toLocaleString()} VNĐ</div>
                    </div>
                    <div style="padding-top:8px;color:#475569">Phương thức: <strong>${d.TenPhuongThuc || 'Chưa xác định'}</strong></div>
                    <div style="padding-top:12px;display:flex;gap:8px;justify-content:flex-end;">
                        <button class="btn-modal secondary" onclick="closeModal()">Đóng</button>
                        <button class="btn-modal primary" onclick="window.print()">In hóa đơn</button>
                    </div>
                </div>
            `;
            document.getElementById('phieu-kham-result-area').innerHTML = html;
            document.getElementById('success-modal-title').innerText = 'Hóa đơn giao dịch';
            document.getElementById('success-modal-icon').innerText = 'receipt_long';
            document.getElementById('btn-go-pk').classList.add('hidden');
            document.getElementById('success-modal').classList.remove('hidden');
        }).catch(() => showAlert('Lỗi khi tải dữ liệu hóa đơn'));
}

// =========================================================================
// XEM CHI TIẾT PHIẾU KHÁM (GIỐNG MODAL ĐẶT THÀNH CÔNG)
// =========================================================================
function viewPhieuKhamDetail(code) {
    const pk = allPhieuKham.find(p => p.MaPhieuKhamCode === code);
    if (!pk) return;

    document.getElementById('success-modal-title').innerText = "Chi tiết phiếu khám";
    document.getElementById('success-modal-icon').style.color = "#0284c7";
    document.getElementById('success-modal-icon').innerText = "info";
    document.getElementById('btn-go-pk').classList.add('hidden');

    const todayStr = formatDate(pk.NgayTao);
    const timeStr = pk.GioTiepNhan ? pk.GioTiepNhan.substring(0,5) : '-';
    const sttNum = pk.STT || '-';
    const lyDoKhamS = pk.LyDoKham
                    ? (pk.LyDoKham.length > 30 ? pk.LyDoKham.substring(0,50) + '...' : pk.LyDoKham)
                    : '<span style="color:#94a3b8;font-style:italic;">-</span>';

    const html = `
        <div class="phieu-kham-result">
            <div class="pk-header">
                <div class="pk-icon">
                    <span class="material-symbols-outlined">receipt_long</span>
                </div>
                <div class="pk-title">
                    <h3>Thông tin phiếu khám</h3>
                    <p>Mã quản lý hệ thống: ${code}</p>
                </div>
            </div>

            <div class="pk-stt-box">
                <span class="stt-label">Số thứ tự khám trong ngày</span>
                <span class="stt-number">${sttNum}</span>
            </div>

            <div class="pk-code-row">
                <span class="code-label">Mã phiếu khám</span>
                <span class="code-val">${code}</span>
            </div>

            <div class="pk-info-grid">
                <div class="pk-info-item">
                    <div class="pi-label">Ngày khám</div>
                    <div class="pi-val">${todayStr}</div>
                </div>
                <div class="pk-info-item">
                    <div class="pi-label">Giờ tiếp nhận</div>
                    <div class="pi-val">${timeStr}</div>
                </div>
                <div class="pk-info-item">
                    <div class="pi-label">Trạng thái</div>
                    <div class="pi-val" style="font-weight:700; color:${pk.MaTrangThai == 3 ? '#16a34a' : '#0284c7'};">
                        ${pk.TenTrangThai || 'Chờ phân công'}
                    </div>
                </div>
                <div class="pk-info-item">
                    <div class="pi-label">Mã bệnh nhân</div>
                    <div class="pi-val">#BN-${pk.MaBenhNhan || pk.MaBenhNhanCode || ''}</div>
                </div>
            </div>

            <div class="confirm-note-block" style="margin-bottom: 12px; background:#fff; padding:10px; border-radius:8px; border: 1px solid #e0f2fe;">
                <span class="lbl-block" style="font-size:11px; color:#64748b; font-weight:500;">Vấn đề sức khỏe khai báo:</span>
                <p class="note-p-preview" style="margin:4px 0 0; font-size:13px; color:#1e293b; line-height:1.4;">${lyDoKhamS || 'Không có.'}</p>
            </div>

            <div class="pk-notice">
                <span class="material-symbols-outlined">info</span>
                <span>Xuất trình mã phiếu này tại quầy tiếp đón để được hướng dẫn vào phòng khám chuyên khoa.</span>
            </div>
        </div>
    `;

    document.getElementById('phieu-kham-result-area').innerHTML = html;
    document.getElementById('success-modal').classList.remove('hidden');
}

// =========================================================================
// BƯỚC WIZARD ĐẶT LỊCH
// =========================================================================
function updateStepUI() {
    const titles = [
        "Mô tả vấn đề sức khỏe của bạn",
        "Xác nhận thông tin đặt lịch"
    ];

    for (let i = 1; i <= 2; i++) {
        document.getElementById(`step-${i}-content`).className = (i === currentStep) ? "animate-dl-fade" : "hidden";
    }

    document.getElementById('wz-current-title').innerText = titles[currentStep - 1];

    for (let i = 1; i <= 2; i++) {
        const el = document.getElementById(`wz-step-${i}`);
        if (i < currentStep)       el.className = "wz-step done";
        else if (i === currentStep) el.className = "wz-step active";
        else                        el.className = "wz-step";
    }

    const conn = document.getElementById('wz-conn-1');
    conn.className = (currentStep > 1) ? "wz-connector done" : "wz-connector";

    document.getElementById('prev-btn').classList.toggle('hidden', currentStep === 1);

    const nextBtn   = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-btn');

    if (currentStep === 2) {
        nextBtn.classList.add('hidden');
        submitBtn.classList.remove('hidden');
    } else {
        submitBtn.classList.add('hidden');
        const val = document.getElementById('health-issue').value.trim();
        if (val.length >= 10) nextBtn.classList.remove('hidden');
        else nextBtn.classList.add('hidden');
    }
}

function nextStep() {
    const val = document.getElementById('health-issue').value.trim();
    if (val.length < 10) {
        showAlert('Vui lòng mô tả vấn đề sức khỏe ít nhất 10 ký tự.');
        return;
    }
    document.getElementById('confirm-health-issue').innerText = val;
    document.getElementById('confirm-date').innerText = formatDate(getTodayString()) + ' (hôm nay)';

    currentStep = 2;
    updateStepUI();
}

function prevStep() {
    if (currentStep > 1) { currentStep--; updateStepUI(); }
}

// =========================================================================
// GỬI ĐẶT LỊCH + TẠO PHIẾU KHÁM
// =========================================================================
function completeBooking() {
    const ghiChu = document.getElementById('health-issue').value.trim();
    if (ghiChu.length < 10) {
        showAlert('Vấn đề sức khỏe không hợp lệ. Vui lòng quay lại bước 1.');
        currentStep = 1; updateStepUI(); return;
    }

    const submitBtn = document.getElementById('submit-btn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = `<span class="btn-spinner"></span> Đang xử lý...`;

    fetch('src/api/lichHen.php?action=create_booking', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ ghi_chu: ghiChu })
    })
    .then(r => r.json())
    .then(lichHenResult => {
        if (lichHenResult.status !== 'success') {
            throw new Error(lichHenResult.message || 'Lỗi tạo lịch hẹn.');
        }
        const maBenhNhan = lichHenResult.maBenhNhan || 0;

        return fetch('src/api/createPhieuKham.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                maBenhNhan: maBenhNhan,
                ghiChu: ghiChu,
                maTrangThai: 9,
                maGoiKham: window.selectedPackageCode || null,
            })
        });
    })
    .then(r => r.json())
    .then(pkResult => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = `<span class="material-symbols-outlined">check_circle</span> Xác nhận đặt lịch`;

        if (!pkResult.success) {
            throw new Error(pkResult.message || 'Lỗi tạo phiếu khám. Vui lòng thử lại.');
        }

        showBookingSuccessModal(pkResult.data, ghiChu);
        switchView('pk');
        loadMyPhieuKham();
        resetForm();
    })
    .catch(err => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = `<span class="material-symbols-outlined">check_circle</span> Xác nhận đặt lịch`;
        showAlert('Đặt lịch thất bại: ' + err.message);
    });
}

// =========================================================================
// HIỂN THỊ MODAL THÀNH CÔNG SAU KHI ĐẶT MỚI
// =========================================================================
function showBookingSuccessModal(pkData, ghiChu) {
    document.getElementById('success-modal-title').innerText = "Đặt lịch thành công!";
    document.getElementById('success-modal-icon').style.color = "#16a34a";
    document.getElementById('success-modal-icon').innerText = "check_circle";
    document.getElementById('btn-go-pk').classList.remove('hidden');

    const today = formatDate(getTodayString());
    const now   = new Date();
    const timeStr = String(now.getHours()).padStart(2,'0') + ':' + String(now.getMinutes()).padStart(2,'0');

    const html = `
        <div class="phieu-kham-result">
            <div class="pk-header">
                <div class="pk-icon">
                    <span class="material-symbols-outlined">receipt_long</span>
                </div>
                <div class="pk-title">
                    <h3>Phiếu khám đã được tạo</h3>
                    <p>Vui lòng lưu thông tin phiếu khám bên dưới</p>
                </div>
            </div>

            <div class="pk-stt-box">
                <span class="stt-label">Số thứ tự khám hôm nay</span>
                <span class="stt-number">${pkData.sttNgay || pkData.stt || '-'}</span>
            </div>

            <div class="pk-code-row">
                <span class="code-label">Mã phiếu khám</span>
                <span class="code-val">${pkData.maPhieuKhamCode}</span>
            </div>

            <div class="pk-info-grid">
                <div class="pk-info-item">
                    <div class="pi-label">Ngày khám</div>
                    <div class="pi-val">${today}</div>
                </div>
                <div class="pk-info-item">
                    <div class="pi-label">Giờ tiếp nhận</div>
                    <div class="pi-val">${timeStr}</div>
                </div>
                <div class="pk-info-item">
                    <div class="pi-label">Trạng thái</div>
                    <div class="pi-val" style="color:#0284c7;">Chờ phân công</div>
                </div>
                <div class="pk-info-item">
                    <div class="pi-label">Mã bệnh nhân</div>
                    <div class="pi-val">#BN-${pkData.maBenhNhan}</div>
                </div>
                ${pkData.maGoiKham ? `
                <div class="pk-info-item">
                    <div class="pi-label">Gói khám</div>
                    <div class="pi-val">${(packagesMap[pkData.maGoiKham] && packagesMap[pkData.maGoiKham].title) ? packagesMap[pkData.maGoiKham].title : pkData.maGoiKham}</div>
                </div>
                ` : ''}
            </div>

            <div class="pk-notice">
                <span class="material-symbols-outlined">warning</span>
                <span>Vui lòng đến quầy lễ tân và xuất trình <strong>mã phiếu khám</strong> để được tiếp nhận và phân công bác sĩ phù hợp.</span>
            </div>
        </div>
    `;

    document.getElementById('phieu-kham-result-area').innerHTML = html;
    document.getElementById('success-modal').classList.remove('hidden');
}

// =========================================================================
// MODAL HELPERS
// =========================================================================
function closeModal() {
    document.getElementById('success-modal').classList.add('hidden');
}

function showSimpleSuccess(title, msg) {
    document.getElementById('simple-modal-title').innerText = title;
    document.getElementById('simple-modal-message').innerText = msg;
    document.getElementById('simple-success-modal').classList.remove('hidden');
}
function closeSimpleModal() {
    document.getElementById('simple-success-modal').classList.add('hidden');
}

// =========================================================================
// RESET FORM VỀ BƯỚC 1
// =========================================================================
function resetForm() {
    currentStep = 1;
    document.getElementById('health-issue').value = '';
    document.getElementById('char-counter').textContent = '0 / 500 ký tự';
    document.getElementById('char-counter').className = 'char-counter';
    updateStepUI();
}
</script>