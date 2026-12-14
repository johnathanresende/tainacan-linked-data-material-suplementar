<?php
/**
 * VC-01 — RP-06 (origem IL-05): a concatenacao de valores multiplos nos canais de
 * publicacao permite recuperacao INEQUIVOCA?
 *
 * Constitui valores experimentais que contem os PROPRIOS separadores usados pelo
 * software, e, decisivamente, DOIS CONJUNTOS DISTINTOS de valores que, se nao
 * houver escape, produzem a MESMA cadeia concatenada.
 *
 *   separador de multiplicidade observado: " | "
 *   separador de hierarquia observado:     " > "
 *
 * Item A: VC01 = ["Ana | Bruno", "Carlos"]      -> concatenaria "Ana | Bruno | Carlos"
 * Item B: VC01 = ["Ana", "Bruno | Carlos"]      -> concatenaria "Ana | Bruno | Carlos"
 *
 * Se as duas cadeias coincidirem, a decodificacao e ambigua e a recuperacao dos
 * valores originais e impossivel a partir da representacao publicada.
 *
 * Alem disso, um termo cujo NOME contem " > " testa o separador de hierarquia.
 *
 * AMBIENTE: instancia 5 (lab5), copia isolada da instancia 4, porta 8082.
 * Nao toca nas instancias 1 a 4.
 *
 * Execucao: php -d error_reporting=E_ALL /home/claude/bin5/vc01-constituir.php
 */
$_SERVER['HTTP_HOST']      = '127.0.0.1:8082';
$_SERVER['REQUEST_URI']    = '/';
$_SERVER['SERVER_NAME']    = '127.0.0.1';
$_SERVER['REQUEST_METHOD'] = 'GET';

require_once '/home/claude/lab5/wp/wp-load.php';
wp_set_current_user( 1 );

$RepCol  = \Tainacan\Repositories\Collections::get_instance();
$RepMeta = \Tainacan\Repositories\Metadata::get_instance();
$RepItem = \Tainacan\Repositories\Items::get_instance();
$RepIM   = \Tainacan\Repositories\Item_Metadata::get_instance();
$RepTax  = \Tainacan\Repositories\Taxonomies::get_instance();
$RepTerm = \Tainacan\Repositories\Terms::get_instance();

const COL = 18;   // "Objetos museologicos"
const TAX = 30;   // "Conceitos"

function erro( $msg, $ent = null ) {
	echo "FALHA: $msg\n";
	if ( $ent && method_exists( $ent, 'get_errors' ) ) { print_r( $ent->get_errors() ); }
	exit( 1 );
}

$saida = array( 'executado_em' => gmdate( 'c' ), 'ambiente' => 'instancia 5, lab5, porta 8082' );

echo "===== VC-01: separadores dentro dos valores =====\n\n";

// ---------------------------------------------------------------- metadado
$col = $RepCol->fetch( COL );
$col || erro( 'colecao ' . COL . ' nao encontrada' );

$md = new \Tainacan\Entities\Metadatum();
$md->set_name( 'VC01 Colaboradores' );
$md->set_collection_id( COL );
$md->set_metadata_type( 'Tainacan\Metadata_Types\Text' );
$md->set_multiple( 'yes' );
$md->set_status( 'publish' );
// dc:contributor nao tinha declarante algum na colecao
$md->set_exposer_mapping( array( 'dublin-core' => 'dc:contributor' ) );
$md->validate() || erro( 'metadado VC01', $md );
$md = $RepMeta->insert( $md );
printf( "metadado criado: id=%d  nome=%s  multiple=%s  mapping=%s\n",
	$md->get_id(), $md->get_name(), $md->get_multiple(),
	json_encode( $md->get_exposer_mapping() ) );
$saida['metadatum_id'] = $md->get_id();

// ---------------------------------------------------------------- termo com " > "
$termo = new \Tainacan\Entities\Term();
$termo->set_name( 'Vaso > cerimonial' );   // o NOME contem o separador de hierarquia
$termo->set_taxonomy( 'tnc_tax_' . TAX );
$termo->set_parent( 0 );
$termo->validate() || erro( 'termo com separador', $termo );
$termo = $RepTerm->insert( $termo );
printf( "termo criado:    id=%d  nome=%s\n", $termo->get_term_id(), $termo->get_name() );
$saida['term_id']   = $termo->get_term_id();
$saida['term_name'] = $termo->get_name();

// ---------------------------------------------------------------- itens
function cria_item( $titulo, $slug, $valores, $md, $termo_id ) {
	global $RepItem, $RepIM, $RepMeta;
	$it = new \Tainacan\Entities\Item();
	$it->set_title( $titulo );
	$it->set_slug( $slug );
	$it->set_collection_id( COL );
	$it->set_status( 'publish' );
	$it->validate() || erro( "item $titulo", $it );
	$it = $RepItem->insert( $it );

	$im = new \Tainacan\Entities\Item_Metadata_Entity( $it, $md );
	$im->set_value( $valores );
	$im->validate() || erro( "valores de $titulo", $im );
	$RepIM->insert( $im );

	// o termo com " > " no nome vai ao metadado de taxonomia (38, "Conceito")
	if ( $termo_id ) {
		$mdTax = $RepMeta->fetch( 38 );
		$imt = new \Tainacan\Entities\Item_Metadata_Entity( $it, $mdTax );
		$imt->set_value( array( $termo_id ) );
		if ( $imt->validate() ) { $RepIM->insert( $imt ); }
	}
	return $it;
}

$valoresA = array( 'Ana | Bruno', 'Carlos' );
$valoresB = array( 'Ana', 'Bruno | Carlos' );

$itA = cria_item( 'VC01 item A', 'vc01-item-a', $valoresA, $md, $saida['term_id'] );
$itB = cria_item( 'VC01 item B', 'vc01-item-b', $valoresB, $md, null );

printf( "\nitem A: id=%d  slug=%s\n  valores gravados: %s\n",
	$itA->get_id(), $itA->get_slug(), json_encode( $valoresA, JSON_UNESCAPED_UNICODE ) );
printf( "item B: id=%d  slug=%s\n  valores gravados: %s\n",
	$itB->get_id(), $itB->get_slug(), json_encode( $valoresB, JSON_UNESCAPED_UNICODE ) );

$saida['item_a'] = array( 'id' => $itA->get_id(), 'slug' => $itA->get_slug(), 'valores' => $valoresA );
$saida['item_b'] = array( 'id' => $itB->get_id(), 'slug' => $itB->get_slug(), 'valores' => $valoresB );

// --------------------------------------------- leitura imediata pelo repositorio
echo "\n----- leitura pelo repositorio, antes de qualquer canal HTTP -----\n";
foreach ( array( 'A' => $itA, 'B' => $itB ) as $r => $it ) {
	$im = $RepIM->get_metadatum_value( $it, $md );
	printf( "item %s  get_value()      = %s\n", $r, json_encode( $im->get_value(), JSON_UNESCAPED_UNICODE ) );
	printf( "item %s  value_as_string  = %s\n", $r, $im->get_value_as_string() );
	$saida[ 'item_' . strtolower( $r ) ]['get_value']       = $im->get_value();
	$saida[ 'item_' . strtolower( $r ) ]['value_as_string'] = $im->get_value_as_string();
}

file_put_contents( '/home/claude/vc/EVIDENCIAS-COMPLEMENTARES/vc01-constituicao.json',
	json_encode( $saida, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
echo "\nregistro: vc/EVIDENCIAS-COMPLEMENTARES/vc01-constituicao.json\n";
