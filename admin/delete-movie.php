<?php
require_once __DIR__.'/../includes/functions.php';
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('admin/movies.php');
require_admit();
verify_csrf();
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if($id){
    db()->prepare('DELETE FROM movies WHERE id=?')->execute([$id]);
    flash('notice','Film deleted.');
}
redirect('admin/movies.php');
