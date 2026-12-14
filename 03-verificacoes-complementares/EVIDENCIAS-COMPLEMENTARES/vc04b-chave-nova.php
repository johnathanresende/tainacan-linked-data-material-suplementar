<?php
$_SERVER['HTTP_HOST']='127.0.0.1:8082'; $_SERVER['REQUEST_URI']='/'; $_SERVER['REQUEST_METHOD']='GET';
ini_set('display_errors','1'); error_reporting(E_ALL);
require_once '/home/claude/lab5/wp/wp-load.php';
wp_set_current_user(1);
$termo = 2; $chave = 'vc04_chave_nova_' . gmdate('YmdHis');
$valor = 'http://vocab.getty.edu/aat/300264092';
echo "===== VC-04b: distinguir 'gravacao falhou' de 'chave ja existia' =====\n";
echo "executado em: " . gmdate('c') . " (verificacao posterior)\n\n";
printf("chave NOVA: %s\n", $chave);
$ret = add_term_meta($termo, $chave, $valor, true);
printf("add_term_meta -> retorno: %s (tipo %s)\n", var_export($ret,true), gettype($ret));
printf("get_term_meta -> retorno: %s\n", var_export(get_term_meta($termo,$chave,true),true));
echo "\n--- repetindo a MESMA chave, agora existente ---\n";
$ret2 = add_term_meta($termo, $chave, $valor, true);
printf("add_term_meta -> retorno: %s (tipo %s)\n", var_export($ret2,true), gettype($ret2));
echo "\nINTERPRETACAO: um identificador de meta no primeiro caso e false no segundo\n";
echo "demonstram que o false observado em VC-04 decorre de a chave JA EXISTIR,\n";
echo "e nao de falha de gravacao. As chaves preexistentes foram gravadas pelo\n";
echo "fixture da investigacao original e herdadas pela cadeia de instancias.\n";
// limpeza da chave experimental, para nao deixar residuo
delete_term_meta($termo, $chave);
printf("\nchave experimental removida: %s\n", var_export(get_term_meta($termo,$chave,true),true));
