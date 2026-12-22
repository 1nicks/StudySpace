# Casos de Teste — Materiais

> **Status:** Automatizados em `tests/Feature/Admin/MaterialManagementTest.php` e `tests/Feature/SubjectMaterialsTest.php`.

| Código | Cenário e resultado esperado | Teste |
|---|---|---|
| TC-MAT-01 | Cadastro de link | `MaterialManagementTest::test_administrador_cadastra_um_link` |
| TC-MAT-02 | Cadastro de arquivo, no disco privado e com nome sorteado | `MaterialManagementTest::test_administrador_cadastra_um_arquivo_no_disco_privado` |
| TC-MAT-03 | Cadastro de texto, com linhas e recuos | `MaterialManagementTest::test_administrador_cadastra_um_texto_e_mantem_as_linhas` |
| TC-MAT-04 | Validação dos campos de cada tipo | `MaterialManagementTest::test_material_valida_os_campos_do_tipo_escolhido` |
| TC-MAT-05 | Link aceita somente `http` e `https` | `MaterialManagementTest::test_link_aceita_somente_http_e_https` |
| TC-MAT-06 | Formato, conteúdo e tamanho do arquivo | `MaterialManagementTest::test_arquivo_respeita_formato_e_limite` |
| TC-MAT-07 | O limite mostrado é o que o servidor aceita | `MaterialManagementTest::test_formulario_informa_o_limite_que_o_servidor_aceita` |
| TC-MAT-08 | Tamanho por extenso | `MaterialManagementTest::test_tamanho_do_arquivo_por_extenso` |
| TC-MAT-09 | Edição mantém o tipo e o arquivo atual | `MaterialManagementTest::test_edicao_mantem_o_tipo_e_o_arquivo_atual` |
| TC-MAT-10 | Trocar o arquivo não apaga o anterior | `MaterialManagementTest::test_trocar_o_arquivo_nao_apaga_o_anterior` |
| TC-MAT-11 | Edição de link e de texto | `MaterialManagementTest::test_administrador_edita_link_e_texto` |
| TC-MAT-12 | Material novo no fim da lista e mudança de ordem | `MaterialManagementTest::test_material_novo_entra_no_fim_e_pode_mudar_de_ordem` |
| TC-MAT-13 | Inativar e reativar sem apagar | `MaterialManagementTest::test_administrador_inativa_e_reativa_sem_apagar` |
| TC-MAT-14 | Lista só com os materiais da disciplina | `MaterialManagementTest::test_listagem_mostra_so_os_materiais_da_disciplina` |
| TC-MAT-15 | Integridade entre material e disciplina | `MaterialManagementTest::test_banco_impede_apagar_disciplina_com_materiais` |
| TC-MAT-16 | Estudante não acessa a gestão | `MaterialManagementTest::test_estudante_nao_acessa_a_gestao_de_materiais` |
| TC-MAT-17 | Visitante vai para a entrada | `MaterialManagementTest::test_visitante_vai_para_a_entrada` |
| TC-MAT-18 | Estudante vê os materiais ativos, na ordem | `SubjectMaterialsTest::test_estudante_ve_os_materiais_ativos_na_ordem_definida` |
| TC-MAT-19 | A grade leva à página e conta os materiais ativos | `SubjectMaterialsTest::test_grade_leva_a_pagina_da_disciplina_e_conta_os_materiais_ativos` |
| TC-MAT-20 | Disciplina sem material | `SubjectMaterialsTest::test_disciplina_sem_material_explica_o_que_falta` |
| TC-MAT-21 | Disciplina de outro curso ou inativa é recusada | `SubjectMaterialsTest::test_estudante_nao_ve_disciplina_de_outro_curso_nem_inativa` |
| TC-MAT-22 | Download por estudante do curso | `SubjectMaterialsTest::test_estudante_do_curso_baixa_o_arquivo` |
| TC-MAT-23 | Download recusado para quem não pode ver | `SubjectMaterialsTest::test_arquivo_so_sai_para_quem_pode_ver_o_material` |
| TC-MAT-24 | Download inexistente | `SubjectMaterialsTest::test_download_inexistente_responde_pagina_nao_encontrada` |
| TC-MAT-25 | Conteúdo escapado | `SubjectMaterialsTest::test_conteudo_do_material_e_escapado` |
| TC-MAT-26 | Texto longo abre a pedido | `SubjectMaterialsTest::test_texto_longo_abre_a_pedido` |
| TC-MAT-27 | Envio acima do limite do PHP | `SubjectMaterialsTest::test_envio_acima_do_limite_do_php_mostra_a_pagina_em_portugues` |
