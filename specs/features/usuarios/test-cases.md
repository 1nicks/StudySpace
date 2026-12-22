# Casos de Teste — Usuários

> **Status:** Automatizados em `tests/Feature/Admin/UserManagementTest.php`.

| Código | Cenário e resultado esperado | Teste |
|---|---|---|
| TC-USR-01 | Administrador cadastra estudante com curso | `UserManagementTest::test_administrador_cadastra_estudante_com_curso` |
| TC-USR-02 | Estudante exige curso, e administrador não recebe curso | `UserManagementTest::test_estudante_precisa_de_curso_e_administrador_nao_recebe_curso` |
| TC-USR-03 | E-mail repetido e perfil inexistente são recusados | `UserManagementTest::test_cadastro_recusa_email_repetido_e_perfil_inexistente` |
| TC-USR-04 | Edição e troca de perfil sem alterar a senha | `UserManagementTest::test_administrador_edita_usuario_e_muda_o_perfil` |
| TC-USR-05 | Estudante continua em curso que ficou inativo | `UserManagementTest::test_estudante_pode_continuar_no_curso_que_ficou_inativo` |
| TC-USR-06 | Ninguém altera o próprio perfil ou situação | `UserManagementTest::test_administrador_nao_muda_o_proprio_perfil_nem_a_propria_situacao` |
| TC-USR-07 | Inativar e reativar sem apagar | `UserManagementTest::test_administrador_inativa_e_reativa_usuario_sem_apagar` |
| TC-USR-08 | Estudante não acessa a gestão de usuários | `UserManagementTest::test_estudante_nao_acessa_a_gestao_de_usuarios` |
| TC-USR-09 | Senha e token não expostos, data em DD/MM/AAAA | `UserManagementTest::test_listagem_mostra_data_brasileira_e_nao_expoe_senha` |
