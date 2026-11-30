<?php
require_once 'config.php'; require_login(); $title='Panel principal';
$students=(int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$materials=(int)$pdo->query('SELECT COUNT(*) FROM materials')->fetchColumn();
$active=(int)$pdo->query("SELECT COUNT(*) FROM loans WHERE status='Prestado'")->fetchColumn();
$late=(int)$pdo->query("SELECT COUNT(*) FROM loans WHERE status='Prestado' AND due_date < CURDATE()")->fetchColumn();
$recent=$pdo->query("SELECT l.id,l.loan_date,l.due_date,s.full_name,m.name AS material,m.category FROM loans l JOIN students s ON s.id=l.student_id JOIN materials m ON m.id=l.material_id ORDER BY l.id DESC LIMIT 7")->fetchAll();
require 'header.php';
?>
<section class="welcome"><div><p class="eyebrow">BIENVENIDA</p><h1>Control de préstamos escolares</h1><p>Administra los libros y equipos de la unidad educativa desde un solo lugar.</p></div><div class="welcome-icon">▤</div></section>
<section class="stats">
<div class="stat-card"><span>Estudiantes registrados</span><strong><?=$students?></strong><small>Personas en el sistema</small></div>
<div class="stat-card"><span>Materiales registrados</span><strong><?=$materials?></strong><small>Libros y equipos</small></div>
<div class="stat-card"><span>Préstamos activos</span><strong><?=$active?></strong><small>Materiales por devolver</small></div>
<div class="stat-card"><span>Préstamos vencidos</span><strong><?=$late?></strong><small>Requieren seguimiento</small></div>
</section>
<section class="panel"><div class="panel-heading"><div><h3>Últimos préstamos</h3><p>Movimientos registrados recientemente</p></div><a class="btn primary" href="loans.php">Nuevo préstamo</a></div>
<div class="table-wrap"><table><thead><tr><th>Estudiante</th><th>Material</th><th>Área</th><th>Fecha</th><th>Devolución prevista</th></tr></thead><tbody>
<?php foreach($recent as $r): ?><tr><td><?=h($r['full_name'])?></td><td><?=h($r['material'])?></td><td><?=h($r['category'])?></td><td><?=h($r['loan_date'])?></td><td><?=h($r['due_date'])?></td></tr><?php endforeach; ?>
<?php if(!$recent): ?><tr><td colspan="5" class="empty">Todavía no hay préstamos registrados.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require 'footer.php'; ?>
