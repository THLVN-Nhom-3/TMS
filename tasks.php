<?php
require 'config.php';
$allowedStatus=['Chưa thực hiện','Đang thực hiện','Hoàn thành']; $allowedPriority=['Cao','Trung bình','Thấp'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $action=$_POST['action']??'';
  if ($action==='save') {
    $id=(int)($_POST['task_id']??0); $title=trim($_POST['title']??''); $desc=trim($_POST['description']??'');
    $start=$_POST['start_date']?:null; $due=$_POST['due_date']?:null;
    $priority=$_POST['priority']??'Trung bình'; $status=$_POST['status']??'Chưa thực hiện';
    if ($title==='' || !in_array($priority,$allowedPriority,true) || !in_array($status,$allowedStatus,true) || ($start && $due && $due<$start)) { flash('Dữ liệu không hợp lệ. Kiểm tra tên, mức ưu tiên, trạng thái và ngày hạn.','error'); go('tasks.php'.($id?'?edit='.$id:'')); }
    if ($id) { $q=$pdo->prepare('UPDATE tasks SET title=?,description=?,start_date=?,due_date=?,priority=?,status=? WHERE task_id=?'); $q->execute([$title,$desc,$start,$due,$priority,$status,$id]); flash('Đã cập nhật công việc.'); }
    else { $q=$pdo->prepare('INSERT INTO tasks(title,description,start_date,due_date,priority,status) VALUES(?,?,?,?,?,?)'); $q->execute([$title,$desc,$start,$due,$priority,$status]); flash('Đã thêm công việc.'); }
    go('tasks.php');
  }
  if ($action==='delete') { $q=$pdo->prepare('DELETE FROM tasks WHERE task_id=?'); $q->execute([(int)$_POST['task_id']]); flash('Đã xóa công việc và nhắc nhở liên quan.'); go('tasks.php'); }
  if ($action==='remind') { $id=(int)$_POST['task_id']; $when=str_replace('T',' ',$_POST['reminder_time']??''); $q=$pdo->prepare('INSERT INTO reminders(content,reminder_time,task_id) SELECT title,?,task_id FROM tasks WHERE task_id=?'); $q->execute([$when,$id]); flash('Đã lưu nhắc nhở.'); go('tasks.php'); }
}
$edit=null;if(isset($_GET['edit'])){$q=$pdo->prepare('SELECT * FROM tasks WHERE task_id=?');$q->execute([(int)$_GET['edit']]);$edit=$q->fetch();}
$search=trim($_GET['q']??'');$status=$_GET['status']??'';
$sql='SELECT * FROM tasks WHERE 1=1';$params=[];
if($search!==''){$sql.=' AND (title LIKE ? OR description LIKE ?)';$params[]='%'.$search.'%';$params[]='%'.$search.'%';}
if(in_array($status,$allowedStatus,true)){$sql.=' AND status=?';$params[]=$status;}
$sql.=' ORDER BY due_date IS NULL,due_date,task_id DESC';$q=$pdo->prepare($sql);$q->execute($params);$tasks=$q->fetchAll();
nav('tasks','Quản lý công việc'); ?>
<h1>QUẢN LÝ CÔNG VIỆC</h1><p class="sub">Tạo, cập nhật, tìm kiếm và theo dõi trạng thái công việc.</p>
<form class="toolbar" method="get"><input class="field search" name="q" placeholder="Tìm theo tên hoặc mô tả..." value="<?=e($search)?>"><select class="field" name="status"><option value="">Tất cả trạng thái</option><?php foreach($allowedStatus as $s):?><option <?=$status===$s?'selected':''?>><?=e($s)?></option><?php endforeach;?></select><button class="btn light">Tìm kiếm / Lọc</button><a class="btn" href="tasks.php?add=1">＋ Công việc mới</a></form>
<?php if(isset($_GET['edit'])||isset($_GET['add'])): ?><div class="panel"><div class="section-head" style="margin-top:0"><h2><?=$edit?'Chỉnh sửa công việc':'Thêm công việc'?></h2><a class="btn light" href="tasks.php">Đóng</a></div><form method="post"><input type="hidden" name="action" value="save"><input type="hidden" name="task_id" value="<?=e($edit['task_id']??0)?>"><div class="form-grid">
<div class="form-group full"><label>Tên công việc *</label><input required maxlength="180" name="title" value="<?=e($edit['title']??'')?>"></div>
<div class="form-group full"><label>Mô tả</label><textarea name="description"><?=e($edit['description']??'')?></textarea></div>
<div class="form-group"><label>Ngày bắt đầu</label><input type="date" name="start_date" value="<?=e($edit['start_date']??'')?>"></div><div class="form-group"><label>Hạn hoàn thành</label><input type="date" name="due_date" value="<?=e($edit['due_date']??'')?>"></div>
<div class="form-group"><label>Mức độ ưu tiên</label><select name="priority"><?php foreach($allowedPriority as $p):?><option <?=$p===($edit['priority']??'Trung bình')?'selected':''?>><?=e($p)?></option><?php endforeach;?></select></div>
<div class="form-group"><label>Trạng thái</label><select name="status"><?php foreach($allowedStatus as $s):?><option <?=$s===($edit['status']??'Chưa thực hiện')?'selected':''?>><?=e($s)?></option><?php endforeach;?></select></div></div><p><button class="btn">Lưu công việc</button></p></form></div><?php endif;?>
<div class="panel"><div class="section-head" style="margin-top:0"><h2>Danh sách công việc</h2><span class="muted"><?=count($tasks)?> kết quả</span></div><div class="table-wrap"><table><thead><tr><th>CÔNG VIỆC</th><th>NGÀY BẮT ĐẦU</th><th>HẠN HOÀN THÀNH</th><th>ƯU TIÊN</th><th>TRẠNG THÁI</th><th>THAO TÁC</th></tr></thead><tbody>
<?php foreach($tasks as $t):?><tr><td><b class="task-title"><?=e($t['title'])?></b><br><span class="muted"><?=e($t['description'])?></span></td><td><?=e($t['start_date']?:'—')?></td><td><?=e($t['due_date']?:'—')?></td><td><span class="pill <?=$t['priority']==='Cao'?'p-high':($t['priority']==='Thấp'?'p-low':'p-mid')?>"><?=e($t['priority'])?></span></td><td><span class="pill <?=$t['status']==='Hoàn thành'?'s-done':($t['status']==='Đang thực hiện'?'s-doing':'s-wait')?>"><?=e($t['status'])?></span></td><td><div class="actions"><a class="btn small light" href="?edit=<?=$t['task_id']?>">Sửa</a><form method="post" onsubmit="return confirm('Bạn chắc chắn muốn xóa công việc này?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="task_id" value="<?=$t['task_id']?>"><button class="btn small danger">Xóa</button></form></div></td></tr><?php endforeach;?>
<?php if(!$tasks):?><tr><td colspan="6" style="text-align:center;padding:30px;color:#8195a7">Chưa có công việc phù hợp.</td></tr><?php endif;?></tbody></table></div></div>
<div class="section-head"><h2>Thiết lập nhắc nhở</h2></div><div class="panel"><form method="post" class="toolbar" style="margin:0"><input type="hidden" name="action" value="remind"><select class="field" name="task_id" required><option value="">Chọn công việc</option><?php foreach($tasks as $t):?><option value="<?=$t['task_id']?>"><?=e($t['title'])?></option><?php endforeach;?></select><input class="field" type="datetime-local" name="reminder_time" required><button class="btn light">Lưu nhắc nhở</button></form></div>
<?php end_page(); ?>
