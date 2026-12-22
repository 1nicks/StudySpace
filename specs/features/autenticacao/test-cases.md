# Casos de Teste — Autenticação

> **Status:** Automatizados em `tests/Feature/Auth` e `tests/Feature/Console`.

| Código | Cenário e resultado esperado | Teste |
|---|---|---|
| TC-AUT-01 | Estudante cria a própria conta e entra | `RegistrationTest::test_estudante_cria_a_propria_conta_e_entra` |
| TC-AUT-02 | Entrada com credenciais válidas | `AuthenticationTest::test_usuario_entra_com_credenciais_validas` |
| TC-AUT-03 | Entrada com credenciais inválidas é recusada | `AuthenticationTest::test_credenciais_invalidas_sao_recusadas_com_a_mesma_mensagem` |
| TC-AUT-04 | Saída encerra o acesso | `AuthenticationTest::test_usuario_sai_e_perde_o_acesso` |
| TC-AUT-05 | Redefinição de senha com link válido | `PasswordResetTest::test_usuario_cria_nova_senha_com_link_valido` |
| TC-AUT-06 | Bloqueio depois de cinco tentativas | `AuthenticationTest::test_entrada_e_bloqueada_depois_de_cinco_tentativas` |
| TC-AUT-07 | Área protegida exige entrada | `AuthenticationTest::test_area_protegida_exige_entrada` |
| TC-AUT-08 | Conta inativa não entra, e a sessão aberta é encerrada | `AuthenticationTest::test_sessao_de_quem_foi_inativado_e_encerrada` |
| TC-AUT-09 | Cadastro ignora perfil enviado na requisição | `RegistrationTest::test_cadastro_ignora_perfil_enviado_na_requisicao` |
| TC-AUT-10 | Mensagens em português | `RegistrationTest::test_cadastro_exige_os_campos_obrigatorios_com_mensagens_em_portugues` |
| TC-AUT-11 | Comando cria o primeiro administrador | `CreateAdministratorTest::test_comando_cria_administrador` |

A verificação de e-mail, prevista como TC-AUT-06 na versão preliminar, saiu porque não é exigida. O Laravel desativa a checagem de CSRF durante os testes, por isso a suíte confere apenas a presença do token no formulário de entrada.
