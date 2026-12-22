# Casos de Teste — Disciplinas

> **Status:** Automatizados em `tests/Feature/Admin/SubjectManagementTest.php` e `tests/Feature/DashboardTest.php`.

| Código | Cenário e resultado esperado | Teste |
|---|---|---|
| TC-DIS-01 | Disciplina registrada com vínculo ao curso | `SubjectManagementTest::test_administrador_cadastra_disciplina_em_um_curso` |
| TC-DIS-02 | Cursos diferentes podem repetir nome e código | `SubjectManagementTest::test_cursos_diferentes_podem_ter_disciplinas_com_o_mesmo_nome_e_codigo` |
| TC-DIS-03 | Estudante vê apenas as disciplinas ativas do próprio curso | `DashboardTest::test_estudante_ve_somente_disciplinas_ativas_do_proprio_curso` |
| TC-DIS-04 | Listagem filtrada por curso | `SubjectManagementTest::test_listagem_filtra_por_curso` |
| TC-DIS-05 | Validação dos campos e de curso inexistente | `SubjectManagementTest::test_disciplina_valida_os_campos` |
| TC-DIS-06 | Curso inativo não recebe disciplina nova | `SubjectManagementTest::test_curso_inativo_nao_recebe_disciplina_nova` |
| TC-DIS-07 | Nome e código únicos no curso | `SubjectManagementTest::test_nome_e_codigo_nao_se_repetem_no_mesmo_curso` |
| TC-DIS-08 | Disciplina de curso inativo ainda pode ser editada | `SubjectManagementTest::test_disciplina_de_curso_inativo_ainda_pode_ser_editada` |
| TC-DIS-09 | Estudante não acessa a gestão de disciplinas | `SubjectManagementTest::test_estudante_nao_acessa_a_gestao_de_disciplinas` |
| TC-DIS-10 | Inativar sem apagar | `SubjectManagementTest::test_administrador_inativa_disciplina_sem_apagar` |
| TC-DIS-11 | Integridade entre disciplina e curso | `SubjectManagementTest::test_banco_impede_apagar_curso_com_disciplinas` |
