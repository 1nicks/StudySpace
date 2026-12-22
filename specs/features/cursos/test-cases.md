# Casos de Teste — Cursos

> **Status:** Automatizados em `tests/Feature/Admin/CourseManagementTest.php`.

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
