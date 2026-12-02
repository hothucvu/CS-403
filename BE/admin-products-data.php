<?php
require_once __DIR__ . '/bao-helpers.php';
require_once __DIR__ . '/transaction-events.php';
$adminId=bao_require_admin($conn);
$adminProductError='';$adminProducts=[];
try {
    if (($_SERVER['REQUEST_METHOD']??'GET')==='POST') {
        if (!bao_csrf_ok()) throw new RuntimeException('Phiên thao tác đã hết hạn.');
        $id=bao_int($_POST['product_id']??null);
        $action=(string)($_POST['admin_action']??'');
        $decision=(string)($_POST['decision']??'');
        if ($action!=='moderate'||!$id||!in_array($decision,['approved','rejected'],true)) {
            throw new RuntimeException('Chỉ được duyệt hoặc từ chối tin đang chờ.');
        }
        $conn->begin_transaction();
        try {
            $s=$conn->prepare("SELECT user_id,title FROM products WHERE id=? AND status='active' AND moderation_status='pending' FOR UPDATE");
            $s->bind_param('i',$id);$s->execute();$p=$s->get_result()->fetch_assoc();$s->close();
            if (!$p) throw new RuntimeException('Sản phẩm không còn chờ duyệt.');
            $s=$conn->prepare("UPDATE products SET moderation_status=? WHERE id=? AND moderation_status='pending'");
            $s->bind_param('si',$decision,$id);$s->execute();$s->close();
            reuse_event($conn,(int)$p['user_id'],$adminId,'product_moderation',
                $decision==='approved'?'Tin đăng đã được duyệt':'Tin đăng bị từ chối',
                'Sản phẩm #'.$id.' · '.$p['title'], 'layout.php?page=my-orders&filter=listings');
            $conn->commit();bao_flash('success','Đã cập nhật duyệt sản phẩm #'.$id.'.');bao_redirect('admin-products');
        } catch(Throwable $e){$conn->rollback();throw $e;}
    }
    $adminProducts=$conn->query("SELECT p.id,p.title,p.description,p.image_url,p.price,p.status,p.moderation_status,p.transaction_type,
        u.fullname AS seller,c.name AS category FROM products p
        JOIN users u ON u.id=p.user_id JOIN categories c ON c.id=p.category_id
        WHERE p.moderation_status='pending' ORDER BY p.id DESC LIMIT 150")->fetch_all(MYSQLI_ASSOC);
} catch(Throwable $e) {
    error_log('Admin moderation: '.$e->getMessage());
    $adminProductError=$e instanceof RuntimeException?$e->getMessage():'Không thể tải danh sách duyệt sản phẩm. Hãy chạy migration 002.';
}
