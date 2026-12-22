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
| TC-AUT-12 | Erros em várias contas bloqueiam o IP | `AuthenticationTest::test_erros_em_varias_contas_bloqueiam_o_ip` |
| TC-AUT-13 | Bloqueio do IP acaba depois do período | `AuthenticationTest::test_bloqueio_do_ip_acaba_depois_do_periodo` |
| TC-AUT-14 | Entrar na própria conta não zera o limite do IP | `AuthenticationTest::test_entrar_na_propria_conta_nao_zera_o_limite_do_ip` |
| TC-AUT-15 | Cadastro envia o link, e o link confirma a conta | `EmailVerificationTest::test_cadastro_envia_o_link_em_portugues_e_o_link_confirma_a_conta` |
| TC-AUT-16 | Falha no envio não impede o cadastro | `EmailVerificationTest::test_falha_no_envio_nao_impede_o_cadastro_e_fica_registrada` |
| TC-AUT-17 | Pessoa pede outro link | `EmailVerificationTest::test_pessoa_pede_outro_link_e_quem_ja_confirmou_nao_recebe` |
| TC-AUT-18 | Limite de pedidos de link por hora | `EmailVerificationTest::test_pedidos_de_link_tem_limite_por_hora` |
| TC-AUT-19 | Link vencido, alterado ou de outra conta não confirma | `EmailVerificationTest::test_link_vencido_alterado_ou_de_outra_conta_nao_confirma` |
| TC-AUT-20 | Link aberto sem entrar pede a entrada | `EmailVerificationTest::test_link_aberto_sem_entrar_pede_a_entrada_e_depois_confirma` |

O Laravel desativa a checagem de CSRF durante os testes, por isso a suíte confere apenas a presença do token no formulário de entrada.
