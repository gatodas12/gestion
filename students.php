<?php
require_once 'config.php'; require_login(); $title='Estudiantes';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $code=trim($_POST['code']??''); $name=trim($_POST['full_name']??''); $course=trim($_POST['course']??'');
 if($code && $name && $course){ try{$st=$pdo->prepare('INSERT INTO students(code,full_name,course) VALUES(?,?,?)');$st->execute([$code,$name,$course]);flash('Estudiante registrado correctamente.');}catch(PDOException $e){flash('No se pudo registrar. Verifica que el código no esté repetido.','error');} }
 else flash('Completa todos los campos.','error');
 redirect('students.php');
}
$rows=$pdo->query('SELECT * FROM students ORDER BY full_name')->fetchAll(); require 'header.php';
?>
<section class="panel"><h3>Registrar estudiante</h3><form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><div><label>Código o registro</label><input name="code" required></div><div><label>Nombre completo</label><input name="full_name" required></div><div><label>Curso</label><input name="course" placeholder="Ej. 5to A" required></div><div class="form-action"><button class="btn primary">Guardar estudiante</button></div></form></section>
<section class="panel"><div class="panel-heading"><h3>Estudiantes registrados</h3><span class="count"><?=count($rows)?> registros</span></div><div class="table-wrap"><table><thead><tr><th>Código</th><th>Nombre</th><th>Curso</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=h($r['code'])?></td><td><?=h($r['full_name'])?></td><td><?=h($r['course'])?></td></tr><?php endforeach;?><?php if(!$rows):?><tr><td colspan="3" class="empty">No hay estudiantes registrados.</td></tr><?php endif;?></tbody></table></div></section>
<?php require 'footer.php'; ?>
