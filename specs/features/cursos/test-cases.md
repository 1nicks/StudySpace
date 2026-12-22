# Casos de Teste — Cursos

> **Status:** Automatizados em `tests/Feature/Admin/CourseManagementTest.php` e `tests/Feature/Console/RegisterCurriculumTest.php`.

| Código | Cenário e resultado esperado | Teste |
|---|---|---|
| TC-CUR-01 | Cursos distintos são registrados de forma independente | `CourseManagementTest::test_administrador_cadastra_cursos_diferentes` |
| TC-CUR-02 | Cada curso mantém as próprias disciplinas | `SubjectManagementTest::test_cursos_diferentes_podem_ter_disciplinas_com_o_mesmo_nome_e_codigo` |
| TC-CUR-03 | Estudantes de cursos diferentes veem disciplinas diferentes | `DashboardTest::test_estudante_ve_somente_disciplinas_ativas_do_proprio_curso` |
| TC-CUR-04 | Curso diferente de Sistemas de Informação é aceito | `CourseManagementTest::test_administrador_cadastra_cursos_diferentes` |
| TC-CUR-05 | Nome obrigatório, e nome e sigla únicos | `CourseManagementTest::test_curso_exige_nome_e_nao_aceita_duplicado` |
| TC-CUR-06 | Edição por administrador | `CourseManagementTest::test_administrador_edita_curso_mantendo_o_nome` |
| TC-CUR-07 | Estudante não acessa a gestão de cursos | `CourseManagementTest::test_estudante_nao_acessa_a_gestao_de_cursos` |
| TC-CUR-08 | Inativar e reativar | `CourseManagementTest::test_administrador_inativa_e_reativa_curso` |
| TC-CUR-09 | Não existe exclusão | `CourseManagementTest::test_nao_existe_exclusao_de_curso` |
| TC-CUR-10 | Banco impede apagar curso com disciplinas | `SubjectManagementTest::test_banco_impede_apagar_curso_com_disciplinas` |
| TC-CUR-11 | Busca por nome ou sigla | `CourseManagementTest::test_busca_filtra_por_nome_ou_sigla` |
| TC-CUR-12 | Comando cadastra o curso e as 52 disciplinas da grade, por período e carga horária | `RegisterCurriculumTest::test_comando_cadastra_o_curso_e_as_disciplinas_da_grade` |
| TC-CUR-13 | Repetir o comando não altera nada | `RegisterCurriculumTest::test_repetir_o_comando_nao_altera_nada` |
| TC-CUR-14 | Curso já cadastrado é aproveitado, e outros cursos não mudam | `RegisterCurriculumTest::test_curso_existente_sem_disciplinas_e_aproveitado` |
| TC-CUR-15 | Disciplina já cadastrada é preservada | `RegisterCurriculumTest::test_disciplinas_existentes_sao_preservadas` |
| TC-CUR-16 | Disciplina renomeada só volta com confirmação | `RegisterCurriculumTest::test_disciplina_renomeada_so_volta_com_confirmacao` |
| TC-CUR-17 | Curso inativo não recebe a grade | `RegisterCurriculumTest::test_curso_inativo_nao_recebe_a_grade` |
| TC-CUR-18 | Grade inexistente é recusada | `RegisterCurriculumTest::test_grade_inexistente_e_recusada` |
