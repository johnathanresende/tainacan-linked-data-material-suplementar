<?php
/**
 * VC-04 — ID-04 (origem ID-05): recuperação da lacuna de rastreabilidade do bloco V1.
 *
 * ESTA É UMA VERIFICAÇÃO COMPLEMENTAR POSTERIOR, executada na data abaixo.
 * NÃO é evidência primária recuperada da investigação original: a saída do bloco
 * V1 de bin3/fixture2.php, executado nas rodadas anteriores, não foi preservada,
 * e é essa ausência que este script repara — reexecutando o procedimento, não
 * recuperando o registro perdido.
 *
 * Procedimento: registrar e recuperar identificadores externos associados a
 * termos, capturando integralmente o código, os valores, os retornos das
 * operações de gravação e de recuperação, e os registros de erro.
 *
 * AMBIENTE: instância 5 (lab5), cópia isolada da instância 4, porta 8082.
 * Não toca nas instâncias 1 a 4.
 *
 * Execução: php -d error_reporting=E_ALL /home/claude/bin5/vc04-term-meta.php
 */
$_SERVER['HTTP_HOST']      = '127.0.0.1:8082';
$_SERVER['REQUEST_URI']    = '/';
$_SERVER['SERVER_NAME']    = '127.0.0.1';
$_SERVER['REQUEST_METHOD'] = 'GET';

ini_set( 'display_errors', '1' );
error_reporting( E_ALL );

require_once '/home/claude/lab5/wp/wp-load.php';
wp_set_current_user( 1 );

const TAX = 30;   // taxonomia "Conceitos"

$RepTax  = \Tainacan\Repositories\Taxonomies::get_instance();
$RepTerm = \Tainacan\Repositories\Terms::get_instance();

$r = array(
	'verificacao'       => 'VC-04',
	'criterio_novo'     => 'ID-04',
	'criterio_original' => 'ID-05',
	'natureza'          => 'VERIFICACAO COMPLEMENTAR POSTERIOR, nao evidencia primaria da investigacao original',
	'executado_em'      => gmdate( 'c' ),
	'ambiente'          => 'instancia 5 (lab5), pacote oficial Tainacan 1.5.0, WP 7.1.5, PHP ' . PHP_VERSION . ', MariaDB 10.11.14, porta 8082',
	'script'            => __FILE__,
);

echo "===== VC-04: term_meta sobre termo do Tainacan =====\n";
echo "executado em: " . $r['executado_em'] . " (verificacao posterior)\n\n";

// ------------------------------------------------- termo alvo
$tax = $RepTax->fetch( TAX );
$tax || die( "FALHA: taxonomia " . TAX . " nao encontrada\n" );
$slug_tax = $tax->get_db_identifier();

$termos = get_terms( array( 'taxonomy' => $slug_tax, 'hide_empty' => false ) );
if ( is_wp_error( $termos ) || ! $termos ) { die( "FALHA: nenhum termo na taxonomia\n" ); }
$alvo = $termos[0];
printf( "taxonomia: %s (%s)\ntermo alvo: id=%d  nome=%s\n\n", $tax->get_name(), $slug_tax, $alvo->term_id, $alvo->name );
$r['taxonomia']  = array( 'id' => TAX, 'slug' => $slug_tax, 'nome' => $tax->get_name() );
$r['termo_alvo'] = array( 'term_id' => $alvo->term_id, 'nome' => $alvo->name );

// ------------------------------------------------- gravação
$valores = array(
	'uri_externa'      => 'http://vocab.getty.edu/aat/300151343',
	'skos_exactMatch'  => 'https://www.wikidata.org/entity/Q13464614',
);
$r['valores_registrados'] = $valores;

echo "----- gravacao -----\n";
foreach ( $valores as $chave => $valor ) {
	$ret = add_term_meta( $alvo->term_id, $chave, $valor, true );
	$tipo = gettype( $ret );
	printf( "add_term_meta(%d, '%s', '%s', true)\n  retorno: %s (tipo %s)\n",
		$alvo->term_id, $chave, $valor, var_export( $ret, true ), $tipo );
	$r['retorno_gravacao'][ $chave ] = array( 'valor' => $ret, 'tipo' => $tipo,
		'interpretacao' => ( $ret === false ? 'falso: a chave unica ja existia ou a gravacao falhou' : 'identificador de meta devolvido: gravou' ) );
}

// ------------------------------------------------- recuperação
echo "\n----- recuperacao -----\n";
foreach ( array_keys( $valores ) as $chave ) {
	$lido = get_term_meta( $alvo->term_id, $chave, true );
	printf( "get_term_meta(%d, '%s', true)\n  retorno: %s\n", $alvo->term_id, $chave, var_export( $lido, true ) );
	$r['retorno_recuperacao'][ $chave ] = $lido;
	$r['coincide'][ $chave ] = ( $lido === $valores[ $chave ] );
}

// ------------------------------------------------- todas as metas do termo
$todas = get_term_meta( $alvo->term_id );
echo "\n----- todas as metas do termo -----\n";
print_r( $todas );
$r['todas_as_metas'] = $todas;

// ------------------------------------------------- a entidade do Tainacan expõe?
echo "\n----- a entidade Term do Tainacan expoe campo proprio? -----\n";
$ent = $RepTerm->fetch( $alvo->term_id, $slug_tax );
$metodos = array();
foreach ( get_class_methods( $ent ) as $mt ) {
	if ( preg_match( '/uri|semantic|external|meta/i', $mt ) ) { $metodos[] = $mt; }
}
printf( "metodos da entidade que mencionam uri/semantic/external/meta: %s\n",
	$metodos ? implode( ', ', $metodos ) : '(nenhum)' );
$r['metodos_da_entidade'] = $metodos;

// ------------------------------------------------- a taxonomia é visível ao WP/REST?
$obj = get_taxonomy( $slug_tax );
printf( "\ntaxonomia public=%s  show_in_rest=%s\n",
	var_export( $obj ? $obj->public : null, true ),
	var_export( $obj ? $obj->show_in_rest : null, true ) );
$r['taxonomia_wp'] = array( 'public' => $obj ? $obj->public : null, 'show_in_rest' => $obj ? $obj->show_in_rest : null );

file_put_contents( '/home/claude/vc/EVIDENCIAS-COMPLEMENTARES/vc04-resultado.json',
	json_encode( $r, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
echo "\nregistro: vc/EVIDENCIAS-COMPLEMENTARES/vc04-resultado.json\n";
