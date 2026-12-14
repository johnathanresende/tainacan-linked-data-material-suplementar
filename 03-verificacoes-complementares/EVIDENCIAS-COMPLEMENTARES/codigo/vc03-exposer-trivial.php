<?php
/**
 * Plugin Name: VC-03 — exposer trivial de instrumentação
 * Description: Verifica a OPERACIONALIDADE do ponto de extensão que o Tainacan
 *              1.5.0 oferece em sua distribuição oficial, registrando um exposer
 *              trivial por meio do gancho documentado
 *              do_action('tainacan-register-exposers', $handler),
 *              disparado na linha 47 de
 *              classes/exposers/class-tainacan-exposers-handler.php.
 *
 * NATUREZA E LIMITES DESTE CÓDIGO
 *
 * É instrumentação de verificação, e não solução. Especificamente:
 *   - nenhuma linha do código-fonte do Tainacan é alterada;
 *   - o formato produzido é texto simples, deliberadamente trivial;
 *   - NÃO é um exposer RDF, nem JSON-LD, nem qualquer serialização semântica;
 *   - não constitui, nem pretende constituir, solução de publicação em
 *     Linked Data, e o seu êxito nada demonstra quanto à viabilidade de uma.
 *
 * O que o seu êxito demonstraria é apenas isto: que um plugin externo pode
 * receber o manipulador pelo gancho e registrar um mecanismo adicional de
 * publicação que o Tainacan passa a servir.
 *
 * A classe vive em vc03/classe-exposer-trivial.php, subdiretório que o WordPress
 * não carrega automaticamente, e é exigida de dentro do gancho — momento em que
 * a classe-base do Tainacan já existe. Carregá-la no topo falharia, porque os
 * mu-plugins são carregados antes do plugin avaliado.
 *
 * Ambiente: instância 5 (lab5), cópia isolada da instância 4, porta 8082.
 */

add_action(
	'tainacan-register-exposers',
	function ( $handler ) {

		if ( ! class_exists( '\Tainacan\Exposers\Exposer' ) ) {
			error_log( 'VC-03: a classe-base Exposer nao existe; nada a registrar' );
			return;
		}

		if ( ! class_exists( '\VC03\Exposer_Trivial' ) ) {
			require_once __DIR__ . '/vc03/classe-exposer-trivial.php';
		}

		// Sem barra invertida inicial: o manipulador compõe o nome tal como
		// recebido, e uma barra inicial produz "\\VC03\Exposer_Trivial", que o
		// PHP não resolve. O próprio Tainacan registra os seus sem a barra.
		$retorno = $handler->register_exposer( 'VC03\Exposer_Trivial' );

		error_log( sprintf(
			'VC-03: classe carregada=%s | register_exposer devolveu=%s',
			var_export( class_exists( '\VC03\Exposer_Trivial' ), true ),
			var_export( $retorno, true )
		) );
	},
	10,
	1
);
