# Casos de Teste — Progresso do estudante

> **Status:** Automatizados em `tests/Feature/ProgressTest.php` e `tests/Unit/EnrollmentStatusTest.php`.

| Código | Cenário e resultado esperado | Teste |
|---|---|---|
| TC-PRG-01 | Disciplina marcada como concluída para quem marcou | `ProgressTest::test_estudante_marca_disciplina_como_concluida` |
| TC-PRG-02 | Qualquer situação vira qualquer outra, sem apagar nem duplicar o registro | `ProgressTest::test_qualquer_situacao_pode_virar_qualquer_outra` |
| TC-PRG-03 | Marcação em qualquer período e em qualquer ordem | `ProgressTest::test_estudante_marca_disciplinas_de_qualquer_periodo_em_qualquer_ordem` |
| TC-PRG-04 | Disciplinas em andamento reunidas acima da grade | `ProgressTest::test_painel_reune_as_disciplinas_em_andamento_de_periodos_diferentes` |
| TC-PRG-05 | Sem disciplina em andamento, a lista não aparece | `ProgressTest::test_painel_sem_disciplina_em_andamento_nao_mostra_a_lista` |
| TC-PRG-06 | Total de disciplinas e horas concluídas | `ProgressTest::test_painel_soma_disciplinas_e_horas_concluidas` |
| TC-PRG-07 | Situação em texto e no estado do botão, sem depender da cor | `ProgressTest::test_bloco_diz_a_situacao_em_texto_e_no_botao` |
| TC-PRG-08 | Marcação isolada por estudante | `ProgressTest::test_marcacao_de_um_estudante_nao_aparece_para_outro` |
| TC-PRG-09 | Disciplina de outro curso ou inativa não pode ser marcada | `ProgressTest::test_estudante_nao_marca_disciplina_de_outro_curso_nem_inativa` |
| TC-PRG-10 | Administrador e visitante não marcam | `ProgressTest::test_administrador_e_visitante_nao_marcam` |
| TC-PRG-11 | Situação inválida recusada | `ProgressTest::test_situacao_invalida_e_recusada` |
| TC-PRG-12 | Marcação guardada ao inativar a disciplina | `ProgressTest::test_disciplina_inativada_sai_do_progresso_e_a_marcacao_volta_ao_reativar` |
| TC-PRG-13 | Marcação guardada ao trocar de curso | `ProgressTest::test_trocar_de_curso_guarda_as_marcacoes_do_anterior` |
| TC-PRG-14 | Estudante de curso inativo continua marcando | `ProgressTest::test_estudante_de_curso_inativo_continua_marcando` |
| TC-PRG-15 | Grades de exemplo sem marcação | `ProgressTest::test_grades_publicas_nao_tem_marcacao` |
| TC-PRG-16 | Uma marcação por estudante e disciplina | `ProgressTest::test_banco_impede_marcacao_duplicada` |
| TC-PRG-17 | Situações com nome em português | `EnrollmentStatusTest::test_situacoes_tem_nome_em_portugues` |

A marcação sem recarregar a página, sem JavaScript, por teclado e no celular foi conferida em navegador em 22/12/2026, nos temas claro e escuro. Essa conferência não faz parte da suíte automatizada.
