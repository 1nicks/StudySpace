# Casos de Teste — Materiais pessoais

> **Status:** Automatizados em `tests/Feature/Study`.

| Código | Cenário e resultado esperado | Teste |
|---|---|---|
| TC-PES-01 | Página da disciplina oferece o primeiro item | `StudyItemTest::test_pagina_da_disciplina_convida_a_guardar_o_primeiro_item` |
| TC-PES-02 | Estudante cria pasta e nota, e só ele as vê | `StudyItemTest::test_estudante_cria_pasta_e_nota_dentro_dela` |
| TC-PES-03 | Documento vai para o disco privado, com nome sorteado | `StudyItemTest::test_documento_fica_no_disco_privado_e_usa_o_nome_do_arquivo` |
| TC-PES-04 | Download com o nome atual e sem abrir como página | `StudyItemTest::test_download_usa_o_nome_atual_do_item` |
| TC-PES-05 | Pasta e nota não têm download | `StudyItemTest::test_pasta_e_nota_nao_tem_download` |
| TC-PES-06 | Validação dos campos, dos formatos e do limite | `StudyItemTest::test_campos_sao_validados_conforme_o_tipo` |
| TC-PES-07 | Pasta de destino de outra pessoa, de outra disciplina ou removida é recusada | `StudyItemTest::test_pasta_de_destino_precisa_ser_do_proprio_dono_e_da_mesma_disciplina` |
| TC-PES-08 | Dono renomeia, move e edita | `StudyItemTest::test_dono_renomeia_move_e_edita_a_nota` |
| TC-PES-09 | Edição não troca tipo, dono, disciplina nem arquivo | `StudyItemTest::test_edicao_nao_troca_tipo_dono_disciplina_nem_arquivo` |
| TC-PES-10 | Pasta não forma ciclo | `StudyItemTest::test_pasta_nao_entra_nela_mesma_nem_no_que_esta_dentro_dela` |
| TC-PES-11 | Limite de 5 níveis | `StudyItemTest::test_pastas_param_no_limite_de_niveis` |
| TC-PES-12 | Remover não apaga, e restaurar devolve ao lugar | `StudyItemTest::test_remover_nao_apaga_e_restaurar_devolve_ao_lugar` |
| TC-PES-13 | Pasta removida esconde o conteúdo | `StudyItemTest::test_pasta_removida_esconde_o_que_esta_nela_ate_ser_restaurada` |
| TC-PES-14 | Item restaurado sai da pasta que continua removida | `StudyItemTest::test_item_restaurado_sai_da_pasta_que_continua_removida` |
| TC-PES-15 | Só item removido pode ser restaurado | `StudyItemTest::test_so_item_removido_pode_ser_restaurado` |
| TC-PES-16 | Não existe exclusão | `StudyItemTest::test_nao_existe_rota_que_apague_um_item` |
| TC-PES-17 | Nome e texto aparecem escapados | `StudyItemTest::test_nome_e_texto_sao_escapados` |
| TC-PES-18 | Troca de curso não tira o acesso ao que já foi guardado | `StudyItemTest::test_quem_muda_de_curso_ainda_chega_ao_que_guardou` |
| TC-PES-19 | Painel só cita outras disciplinas quando há itens nelas | `StudyItemTest::test_painel_nao_fala_de_outras_disciplinas_sem_necessidade` |
| TC-PES-20 | Conteúdo só abre depois do aceite | `StudySharingTest::test_convidado_so_ve_o_conteudo_depois_de_aceitar` |
| TC-PES-21 | Menu conta os convites sem resposta | `StudySharingTest::test_menu_conta_os_convites_sem_resposta` |
| TC-PES-22 | Convite recusado não dá acesso | `StudySharingTest::test_convite_recusado_nao_da_acesso` |
| TC-PES-23 | Quem aceita baixa, mas não altera nem convida | `StudySharingTest::test_quem_aceita_baixa_mas_nao_altera` |
| TC-PES-24 | Pasta compartilhada cobre o conteúdo atual e o futuro, sem revelar as pastas acima | `StudySharingTest::test_pasta_compartilhada_vale_para_o_que_esta_nela_e_para_o_que_entrar_depois` |
| TC-PES-25 | Item que sai da pasta deixa de ser visto | `StudySharingTest::test_item_que_sai_da_pasta_compartilhada_deixa_de_aparecer` |
| TC-PES-26 | Dono vê quem tem acesso, inclusive pela pasta | `StudySharingTest::test_dono_ve_quem_tem_acesso_inclusive_pela_pasta` |
| TC-PES-27 | Dono retira o acesso | `StudySharingTest::test_dono_retira_o_acesso` |
| TC-PES-28 | Dono cancela um convite | `StudySharingTest::test_dono_cancela_convite_sem_resposta` |
| TC-PES-29 | Convidado sai e só volta com novo convite | `StudySharingTest::test_convidado_sai_e_so_volta_com_convite_novo` |
| TC-PES-30 | Convite repetido não muda o acesso | `StudySharingTest::test_convidar_de_novo_quem_ja_tem_acesso_nao_muda_nada` |
| TC-PES-31 | Resposta igual com e sem conta no e-mail | `StudySharingTest::test_convite_nao_revela_se_o_email_tem_conta` |
| TC-PES-32 | Convite sem conta não passa para um cadastro posterior | `StudySharingTest::test_convite_sem_conta_nao_passa_para_quem_se_cadastra_depois` |
| TC-PES-33 | Validação do e-mail, inclusive o próprio | `StudySharingTest::test_convite_valida_o_email` |
| TC-PES-34 | Limite de convites por hora | `StudySharingTest::test_convites_tem_limite_por_hora` |
| TC-PES-35 | Item removido some para o convidado | `StudySharingTest::test_item_removido_some_para_o_convidado_e_volta_ao_ser_restaurado` |
| TC-PES-36 | Conta inativa do dono suspende o acesso | `StudySharingTest::test_conta_inativa_do_dono_suspende_o_acesso` |
| TC-PES-37 | Menu marca a seção certa | `StudySharingTest::test_menu_marca_compartilhados_ao_abrir_item_de_outra_pessoa` |
| TC-PES-38 | Convite para outro curso não abre a disciplina | `StudySharingTest::test_convite_de_outro_curso_funciona_sem_abrir_a_disciplina` |
| TC-PES-39 | Colega, administrador e convidado sem aceite recebem 404 em todas as rotas | `StudyPrivacyTest::test_quem_nao_tem_acesso_recebe_pagina_nao_encontrada_em_todas_as_rotas` |
| TC-PES-40 | Todas as rotas exigem entrar | `StudyPrivacyTest::test_toda_rota_de_itens_exige_entrar` |
| TC-PES-41 | Item sem acesso responde igual a item inexistente | `StudyPrivacyTest::test_item_sem_acesso_responde_igual_a_item_que_nao_existe` |
| TC-PES-42 | Listas mostram só os próprios itens | `StudyPrivacyTest::test_listas_mostram_somente_os_itens_de_quem_esta_conectado` |
| TC-PES-43 | Nenhuma tela do administrador mostra itens pessoais | `StudyPrivacyTest::test_nenhuma_tela_do_administrador_mostra_itens_pessoais` |
| TC-PES-44 | Administrador convidado vê só o que aceitou | `StudyPrivacyTest::test_administrador_convidado_ve_somente_o_que_aceitou` |
| TC-PES-45 | Convite só muda pelo item a que pertence | `StudyPrivacyTest::test_convite_de_um_item_nao_e_alterado_pelo_endereco_de_outro` |
| TC-PES-46 | Banco impede apagar dono ou pasta com itens | `StudyPrivacyTest::test_banco_impede_apagar_dono_ou_pasta_com_itens` |
| TC-PES-47 | Documento que passa do espaço da conta é recusado | `StudyItemTest::test_documento_que_passa_do_espaco_da_conta_e_recusado` |
| TC-PES-48 | Espaço cheio não impede o uso do que já existe | `StudyItemTest::test_espaco_cheio_nao_impede_pastas_notas_nem_o_uso_do_que_ja_existe` |
| TC-PES-49 | Formulário mostra o espaço usado | `StudyItemTest::test_formulario_de_documento_mostra_o_espaco_usado` |
| TC-PES-50 | Contador do menu confere com a lista, em uma consulta | `StudySharingTest::test_contador_do_menu_usa_uma_consulta_e_confere_com_a_lista` |
| TC-PES-51 | Conta sem e-mail confirmado não recebe convites | `StudySharingTest::test_conta_sem_email_confirmado_nao_recebe_convites` |
| TC-PES-52 | Acesso já aceito fica suspenso até a confirmação | `StudySharingTest::test_acesso_ja_aceito_fica_suspenso_ate_confirmar_o_email` |
| TC-PES-53 | Conta sem e-mail confirmado usa os próprios itens | `StudySharingTest::test_conta_sem_email_confirmado_usa_os_proprios_itens` |
| TC-PES-54 | Aceite simultâneo não desfaz a retirada | `StudySharingTest::test_aceite_simultaneo_nao_desfaz_a_retirada` |
| TC-PES-55 | Mudança de situação parte do estado gravado | `StudySharingTest::test_mudanca_de_situacao_parte_do_estado_gravado` |
