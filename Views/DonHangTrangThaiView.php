<?php include 'ThanhPhan/Header.php'; ?>
<div class="order-status-container">
    <h1 class="page-title">📦 Trạng thái đơn hàng của bạn</h1>

    <?php if (!empty($don_hang_cua_toi)): ?>
        <table class="order-table">
            <thead>
                <tr>
                    <th>Mã đơn hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($don_hang_cua_toi as $dh): ?>
                    <tr>
                        <td><?php echo $dh['id']; ?></td>
                        <td><?php echo date("d/m/Y H:i", strtotime($dh['created_at'])); ?></td>
                        <td class="order-total"><?php echo number_format($dh['total']); ?> VNĐ</td>
                        <td>
                            <?php 
                                if ($dh['status'] == 'dang_xu_ly') {
                                    echo "<span class='status processing'>Đang chuẩn bị hàng</span>";
                                } elseif ($dh['status'] == 'shipping') {
                                    echo "<span class='status shipping'>Đang giao hàng</span>";
                                } elseif ($dh['status'] == 'da_giao') {
                                    echo "<span class='status delivered'>Đã giao hàng</span>";
                                } elseif ($dh['status'] == 'huy') {
                                    echo "<span class='status cancelled'>Đơn hàng đã bị hủy</span>";
                                } else {
                                    echo "<span class='status unknown'>Không xác định</span>";
                                }
                            ?>
                        </td>
                        <td>
                            <a href="Main.php?controller=donhang&action=xem_donhang&id=<?php echo $dh['id']; ?>" class="btn-detail">Xem chi tiết</a>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5">
                            <div class="order-timeline">
                                <div class="step <?php echo ($dh['status']!='')?'completed':''; ?>">
                                    <div class="circle">1</div>
                                    <span>Đã đặt</span>
                                </div>
                                <div class="step <?php echo ($dh['status']=='dang_xu_ly' || $dh['status']=='shipping' || $dh['status']=='da_giao')?'completed':''; ?>">
                                    <div class="circle">2</div>
                                    <span>Đang xử lý</span>
                                </div>
                                <div class="step <?php echo ($dh['status']=='shipping' || $dh['status']=='da_giao')?'active':''; ?>">
                                    <div class="circle">3</div>
                                    <span>Đang giao</span>
                                </div>
                                <div class="step <?php echo ($dh['status']=='da_giao')?'completed':''; ?>">
                                    <div class="circle">4</div>
                                    <span>Hoàn tất</span>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="empty-order">Bạn chưa có đơn hàng nào.</p>
    <?php endif; ?>
</div>
<?php include 'ThanhPhan/Footer.php'; ?>
