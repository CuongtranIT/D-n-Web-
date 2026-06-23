<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$real_role = $_SESSION['user_role'] ?? 'guest';
if ($real_role !== 'admin') {
    echo '<div class="p-6">Bạn không có quyền truy cập trang này.</div>'; return;
}
?>
<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-white border-b border-slate-200 py-6 mb-8 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-slate-800">Quản lý mua gói khám</h1>
            <p class="text-slate-500 text-sm mt-1">Danh sách giao dịch mua gói khám</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div id="admin-purchases-container" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div id="admin-purchases-list">Đang tải...</div>
        </div>
    </div>
</div>

<script>
function loadAdminPurchases() {
    const el = document.getElementById('admin-purchases-list');
    el.innerHTML = 'Đang tải...';
    fetch('src/api/admin_purchases.php')
        .then(r => r.json())
        .then(res => {
            if (res.status !== 'success') { el.innerHTML = '<div style="color:#dc2626">'+(res.message||'Lỗi')+'</div>'; return; }
            if (!res.data || res.data.length === 0) { el.innerHTML = '<div>Chưa có giao dịch.</div>'; return; }
            let html = '<table class="w-full table-auto"><thead><tr><th>ID</th><th>Người mua</th><th>Gói</th><th>Giá</th><th>Trạng thái TT</th><th>Hóa đơn</th><th>Ngày</th><th>Hành động</th></tr></thead><tbody>';
            res.data.forEach(r => {
                html += `<tr class="border-t"><td>${r.id}</td><td>${r.user_name||r.MaTaiKhoan}</td><td>${r.title||r.package_code}</td><td>${Number(r.price).toLocaleString()} VNĐ</td><td>${r.payment_status||''}</td><td>${r.SoHoaDon||''}</td><td>${r.created_at}</td><td><a class="btn-small" href="index.php?page=invoice&purchase_id=${r.id}" target="_blank">Mở hóa đơn</a></td></tr>`;
            });
            html += '</tbody></table>';
            el.innerHTML = html;
        }).catch(() => el.innerHTML = '<div style="color:#dc2626">Không thể tải dữ liệu.</div>');
}

document.addEventListener('DOMContentLoaded', loadAdminPurchases);

function openAdminInvoice(purchaseId) {
    if (!purchaseId) return alert('Không có giao dịch');
    fetch('src/api/getInvoicePurchase.php?purchase_id=' + purchaseId)
        .then(r => r.json())
        .then(res => {
            if (res.status !== 'success') return alert(res.message || 'Không tìm thấy hóa đơn');
            const d = res.data;
            const amount = d.TongThanhToan || d.purchase_price || 0;
            const content = `
                <html><head><title>Hóa đơn ${d.SoHoaDon || ''}</title></head><body>
                <h2>Hóa đơn: ${d.SoHoaDon || ''}</h2>
                <div>Gói: ${d.title || d.package_code}</div>
                <div>Số tiền: ${Number(amount).toLocaleString()} VNĐ</div>
                <div>Phương thức: ${d.TenPhuongThuc || 'Chưa xác định'}</div>
                <hr/>
                <button onclick="window.print()">In hóa đơn</button>
                </body></html>
            `;
            const w = window.open('', '_blank');
            w.document.write(content);
            w.document.close();
        }).catch(() => alert('Lỗi khi tải dữ liệu'));
}
</script>
