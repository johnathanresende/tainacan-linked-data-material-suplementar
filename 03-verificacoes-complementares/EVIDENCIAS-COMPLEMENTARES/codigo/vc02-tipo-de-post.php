<?php
$_SERVER['HTTP_HOST']='127.0.0.1:8082'; $_SERVER['REQUEST_URI']='/'; $_SERVER['REQUEST_METHOD']='GET';
require_once '/home/claude/lab5/wp/wp-load.php';
$pt = get_post_type_object('tnc_col_18_item');
if (!$pt) { echo "tipo de post nao registrado\n"; exit; }
foreach (['name','public','show_ui','show_in_menu','publicly_queryable','rewrite','supports'] as $k) {
    $v = $pt->$k ?? null;
    printf("  %-20s %s\n", $k, is_scalar($v)||is_null($v) ? var_export($v,true) : json_encode($v));
}
printf("  %-20s %s\n", 'supports (get)', json_encode(array_keys(get_all_post_type_supports('tnc_col_18_item'))));
