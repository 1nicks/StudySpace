# Casos de Teste — Conta

> **Status:** Automatizados em `tests/Feature/AccountTest.php` e `tests/Unit/UserInitialsTest.php`.

| Código | Cenário e resultado esperado | Teste |
|---|---|---|
| TC-CON-01 | A página da conta exige entrada | `AccountTest::test_pagina_da_conta_exige_entrada` |
| TC-CON-02 | Estudante e administrador abrem a conta pelo nome na sidebar | `AccountTest::test_estudante_e_administrador_abrem_a_conta_pelo_nome_na_sidebar` |
| TC-CON-03 | A pessoa altera só o próprio nome, e outros dados enviados são ignorados | `AccountTest::test_pessoa_altera_o_proprio_nome_sem_mudar_o_resto_da_conta` |
| TC-CON-04 | O nome segue as regras do cadastro | `AccountTest::test_nome_segue_as_regras_do_cadastro` |
| TC-CON-05 | JPG, PNG e WebP são aceitos e aparecem na sidebar | `AccountTest::test_pessoa_adiciona_foto_nos_formatos_aceitos` |
| TC-CON-06 | O nome original do arquivo não é usado | `AccountTest::test_nome_original_do_arquivo_nao_e_usado` |
| TC-CON-07 | Texto, SVG, GIF, imagem ilegível e arquivo grande são recusados, e nada muda | `AccountTest::test_arquivo_invalido_e_recusado_e_nada_muda` |
| TC-CON-08 | Trocar a foto apaga o arquivo anterior | `AccountTest::test_trocar_a_foto_apaga_o_arquivo_anterior_e_muda_o_endereco` |
| TC-CON-09 | Salvar só o nome mantém a foto | `AccountTest::test_salvar_so_o_nome_mantem_a_foto` |
| TC-CON-10 | Remover a foto volta para as iniciais | `AccountTest::test_remover_a_foto_volta_para_as_iniciais` |
| TC-CON-11 | Cada pessoa recebe somente a própria foto | `AccountTest::test_cada_pessoa_recebe_somente_a_propria_foto` |
| TC-CON-12 | Conta inativa não altera nada | `AccountTest::test_conta_inativa_nao_altera_nada` |
| TC-CON-13 | Iniciais do primeiro e do último nome | `UserInitialsTest::test_iniciais_usam_o_primeiro_e_o_ultimo_nome` |

A prévia e a redução da foto acontecem no navegador e foram conferidas no Chrome, fora da suíte.
