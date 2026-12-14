#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
VC-02 — ID-03 (origem ID-04): comportamento da URI apos alteracao do slug PELA
INTERFACE ADMINISTRATIVA.

Na rodada 3 a alteracao foi programatica, e a URI anterior devolveu 404 sem Location,
com _wp_old_slug vazio. Verifica-se agora se o resultado difere quando a alteracao
ocorre pelo formulario da interface.

Procedimento, conforme autorizado:
  1. registrar a URI original do item experimental e requisita-la;
  2. alterar o slug PELA INTERFACE, se a operacao estiver disponivel;
  3. requisitar a URI original SEM seguir redirecionamentos;
  4. registrar codigo HTTP, cabecalho Location e corpo;
  5. verificar a URI resultante e eventuais registros em _wp_old_slug;
  6. comparar com o resultado programatico anterior.

Caso a operacao NAO esteja disponivel na interface, registra-se a limitacao, sem
substitui-la por outra operacao.

AMBIENTE: instancia 5 (lab5), porta 8082. Nao toca nas instancias 1 a 4.
Execucao: TNC_PORTA=8082 python3 -I /home/claude/bin5/vc02-slug-interface.py
"""
import json
import os
import sys
import time
import urllib.request
import urllib.error

sys.path.insert(0, "/home/claude/bin4")
from navegador import abrir, ir, tela, BASE  # noqa: E402
from playwright.sync_api import sync_playwright  # noqa: E402

COL = 18
ITEM = 64                      # "VC01 item B"; sua evidencia de VC-01 ja foi capturada
SLUG_NOVO = "vc02-slug-alterado-pela-interface"
E = "/home/claude/vc/EVIDENCIAS-COMPLEMENTARES"


def requisitar(url, nome):
    """Requisita sem seguir redirecionamento e registra codigo, cabecalhos e corpo."""
    req = urllib.request.Request(url, method="GET")

    class SemRedirecionar(urllib.request.HTTPRedirectHandler):
        def redirect_request(self, *a, **k):
            return None

    op = urllib.request.build_opener(SemRedirecionar)
    try:
        with op.open(req, timeout=25) as r:
            corpo = r.read().decode("utf-8", "replace")
            cab = dict(r.headers)
            cod = r.status
    except urllib.error.HTTPError as ex:
        corpo = ex.read().decode("utf-8", "replace")
        cab = dict(ex.headers)
        cod = ex.code
    with open(os.path.join(E, nome + ".corpo.txt"), "w", encoding="utf-8") as fh:
        fh.write(corpo)
    with open(os.path.join(E, nome + ".cabecalhos.json"), "w", encoding="utf-8") as fh:
        json.dump({"status": cod, "cabecalhos": cab}, fh, ensure_ascii=False, indent=1)
    return {"status": cod, "location": cab.get("Location"), "bytes": len(corpo),
            "titulo_na_pagina": ("<title>" in corpo)}


def api(rota):
    with urllib.request.urlopen(BASE + rota, timeout=25) as r:
        return json.loads(r.read().decode())


def main():
    r = {"verificacao": "VC-02", "criterio_novo": "ID-03", "criterio_original": "ID-04",
         "executado_em": time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime()),
         "ambiente": "instancia 5 (lab5), pacote oficial 1.5.0, WP 7.1.5, PHP 8.3.6, "
                     "MariaDB 10.11.14, tema tainacan-interface 2.9.0 (arvore Git), porta 8082",
         "item_experimental": ITEM}

    antes = api("/wp-json/tainacan/v2/items/%d" % ITEM)
    r["slug_original"] = antes.get("slug")
    r["uri_original"] = antes.get("url")
    print("URI original :", r["uri_original"])
    r["requisicao_uri_original_antes"] = requisitar(r["uri_original"], "vc02-01-uri-original-antes")
    print("  antes da alteracao:", r["requisicao_uri_original_antes"])

    with sync_playwright() as p:
        nav, pg = abrir(p)
        ir(pg, "/wp-admin/admin.php?page=tainacan_admin#/collections/%d/items/%d/edit" % (COL, ITEM))
        time.sleep(10)
        r["captura_formulario"] = tela(pg, "vc02-02-formulario-item")

        # a operacao esta disponivel na interface?
        campos = pg.eval_on_selector_all(
            "input:visible, textarea:visible",
            """els => els.map(e => ({name: e.getAttribute('name')||'',
                                     id: e.getAttribute('id')||'',
                                     ph: e.getAttribute('placeholder')||'',
                                     valor: (e.value||'').slice(0,80)}))""")
        r["campos_visiveis"] = campos
        alvo = None
        for sel in ('input[name="slug"]', 'input#slug', 'input[name*="slug"]', 'input[id*="slug"]'):
            loc = pg.locator(sel)
            if loc.count():
                alvo = sel
                break
        if alvo is None:
            # o slug pode estar atras de um acionador "Editar slug" ou numa secao recolhida
            for texto in ("Slug", "slug", "URL", "Permalink"):
                try:
                    el = pg.get_by_text(texto, exact=False).first
                    if el.count():
                        el.click()
                        time.sleep(3)
                        for sel in ('input[name="slug"]', 'input[name*="slug"]', 'input[id*="slug"]'):
                            if pg.locator(sel).count():
                                alvo = sel
                                break
                        if alvo:
                            r["acionador_necessario"] = texto
                            break
                except Exception:
                    pass
        r["campo_de_slug_na_interface"] = alvo or "NAO LOCALIZADO"
        print("campo de slug na interface:", r["campo_de_slug_na_interface"])

        if alvo:
            pg.fill(alvo, SLUG_NOVO)
            time.sleep(1)
            r["captura_preenchido"] = tela(pg, "vc02-03-slug-preenchido")
            salvou = False
            for nome in ("Save", "Salvar", "Update", "Publish"):
                b = pg.get_by_role("button", name=nome)
                if b.count():
                    b.first.click()
                    salvou = True
                    r["botao_acionado"] = nome
                    break
            r["acionou_salvar"] = salvou
            print("acionou salvar:", salvou, r.get("botao_acionado"))
            time.sleep(9)
            r["captura_apos_salvar"] = tela(pg, "vc02-04-apos-salvar")
        nav.close()

    depois = api("/wp-json/tainacan/v2/items/%d" % ITEM)
    r["slug_depois"] = depois.get("slug")
    r["uri_depois"] = depois.get("url")
    r["slug_mudou"] = r["slug_depois"] != r["slug_original"]
    print("slug:", r["slug_original"], "->", r["slug_depois"], "| mudou:", r["slug_mudou"])

    if r["slug_mudou"]:
        r["requisicao_uri_original_depois"] = requisitar(r["uri_original"], "vc02-05-uri-original-depois")
        print("  URI original depois:", r["requisicao_uri_original_depois"])
        r["requisicao_uri_nova"] = requisitar(r["uri_depois"], "vc02-06-uri-nova")
        print("  URI nova           :", r["requisicao_uri_nova"])

    with open(os.path.join(E, "vc02-resultado.json"), "w", encoding="utf-8") as fh:
        json.dump(r, fh, ensure_ascii=False, indent=1)
    print("\nregistro: vc/EVIDENCIAS-COMPLEMENTARES/vc02-resultado.json")


if __name__ == "__main__":
    main()
