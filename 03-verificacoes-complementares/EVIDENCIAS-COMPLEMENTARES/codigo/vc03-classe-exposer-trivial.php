<?php
/**
 * VC-03 — classe do exposer trivial de instrumentação.
 *
 * Este arquivo NÃO é carregado automaticamente: ele é exigido por
 * vc03-exposer-trivial.php de dentro do gancho tainacan-register-exposers,
 * momento em que a classe-base do Tainacan já existe.
 *
 * O formato produzido é texto simples, deliberadamente trivial: uma linha por
 * item, com identificador e título. NÃO é RDF, não é JSON-LD, não é serialização
 * semântica alguma, e não constitui solução de publicação em Linked Data.
 */

namespace VC03;

class Exposer_Trivial extends \Tainacan\Exposers\Exposer {

	public $slug = 'vc03-trivial';
	public $accept_no_mapper = true;
	protected $mappers = true;

	public function __construct() {
		$this->set_name( 'VC03 trivial' );
		$this->set_description( 'Instrumentacao de verificacao: texto simples, id e titulo.' );
	}

	public function rest_request_after_callbacks( $response, $handler, $request ) {
		$response->set_headers( array(
			'Content-Type: text/plain; charset=' . get_option( 'blog_charset' ),
			'X-VC03-Exposer: ativo',
		) );

		$dados = $response->get_data();
		$itens = ( is_array( $dados ) && isset( $dados['items'] ) ) ? $dados['items'] : array();

		$linhas = array( '# VC03 exposer trivial - instrumentacao de verificacao' );
		foreach ( $itens as $it ) {
			$linhas[] = ( isset( $it['id'] ) ? $it['id'] : '?' ) . "\t"
				. ( isset( $it['title'] ) ? $it['title'] : '' );
		}
		$linhas[] = '# total: ' . count( $itens );

		$response->set_data( implode( "\n", $linhas ) . "\n" );
		return $response;
	}
}
