# StudySpace — Instruções do Projeto

## 1. Sobre o Projeto

O StudySpace é uma plataforma educacional destinada a estudantes universitários, com recursos para organização acadêmica, disciplinas, conteúdos e atividades.

Prioridades: usabilidade, segurança, desempenho, organização e facilidade de manutenção.

Toda interface e documentação devem utilizar português brasileiro.

## 2. Tecnologias

**Backend**
- PHP 8.4.29
- Laravel 13
- Composer
- Arquitetura MVC

**Frontend**
- Laravel Blade
- Bootstrap 5
- jQuery 4.x
- JavaScript
- CSS3
- Vite

**Banco de dados**
- MariaDB 11.4.12
- InnoDB
- UTF-8 (utf8mb4)
- utf8mb4_unicode_ci

**Ferramentas**
- Git
- PHPUnit/Pest, respeitando a configuração existente.

Não introduza novas tecnologias ou dependências sem justificativa técnica.

## 3. Idioma e Localização

- Idioma: Português brasileiro.
- Localidade: pt_BR.
- Fuso horário: America/Sao_Paulo.
- Datas: DD/MM/AAAA.
- Horários: formato 24 horas.
- Moeda: Real brasileiro (R$).
- Codificação: UTF-8.

Utilize português nas interfaces e documentação. Identificadores técnicos devem seguir as convenções do Laravel.

## 4. Identidade Visual

O StudySpace possui identidade moderna, minimalista e tecnológica.

**Cores institucionais**
- Azul: #16A5FF
- Roxo: #8B3DFF
- Gradiente: linear-gradient(120deg, #16A5FF, #4265FF, #8B3DFF)

**Tema escuro**
- Fundo: #080B18
- Superfície: #12182A
- Texto: #F4F6FF

**Tema claro**
- Fundo: #F5F7FC
- Superfície: #FFFFFF
- Texto: #111827

Requisitos:
- Suportar temas claro e escuro.
- Garantir responsividade e acessibilidade.
- Manter consistência visual.
- Evitar excesso de gradientes e elementos decorativos.
- Não utilizar emojis na interface.

## 5. Arquitetura e Padrões

Respeite as convenções oficiais do Laravel.

- Controllers devem ser objetivos.
- Organize regras de negócio em classes apropriadas.
- Utilize Form Requests para validações quando necessário.
- Utilize Policies para autorização.
- Utilize Eloquent ORM.
- Utilize migrations para alterações no banco.
- Mantenha componentes Blade reutilizáveis.
- Evite duplicação e abstrações desnecessárias.

Não modifique arquivos internos do Laravel ou dependências sem necessidade justificada.

## 6. Banco de Dados

- Utilizar MariaDB 11.4.12.
- Utilizar InnoDB.
- Utilizar utf8mb4.
- Utilizar utf8mb4_unicode_ci como collation padrão.
- Criar migrations para alterações estruturais.
- Definir índices e chaves estrangeiras adequadamente.
- Preservar a integridade dos dados.
- Utilizar transações quando necessário.
- Nunca excluir dados existentes sem autorização.

O ambiente local deve manter a mesma versão do banco de produção.

## 7. Especificações do Projeto

A pasta /specs é a fonte oficial dos requisitos e comportamentos esperados do StudySpace.

Antes de implementar qualquer funcionalidade:

1. Consultar as especificações relacionadas.
2. Identificar regras de negócio e dependências.
3. Verificar ambiguidades e contradições.
4. Criar ou atualizar a especificação da funcionalidade.
5. Preparar um plano técnico.
6. Solicitar aprovação para decisões relevantes de produto ou arquitetura.

Nunca invente regras de negócio ou altere requisitos aprovados silenciosamente.

Quando faltar informação, pergunte.

## 8. Processo de Desenvolvimento

Toda funcionalidade deve seguir o ciclo:

ESPECIFICAR → PLANEJAR → IMPLEMENTAR → TESTAR → REVISAR → DOCUMENTAR

Cada funcionalidade deve possuir:
- spec.md: especificação funcional.
- plan.md: planejamento técnico.
- test-cases.md: cenários de teste.

Desenvolva em etapas pequenas e mantenha as alterações dentro do escopo aprovado.

## 9. Testes e Qualidade

- Criar testes para regras de negócio.
- Validar permissões e autorizações.
- Testar cenários alternativos e situações excepcionais.
- Executar os testes após alterações.
- Nunca remover testes apenas para obter aprovação.
- Verificar os critérios de aceite antes de concluir uma funcionalidade.

## 10. Segurança

- Validar todas as entradas.
- Preservar a proteção CSRF.
- Implementar autenticação e autorização adequadas.
- Prevenir SQL Injection e XSS.
- Proteger informações sensíveis.
- Nunca expor credenciais.
- Não desativar mecanismos de segurança para contornar problemas.

## 11. Documentação

Manter atualizados:
- /specs: requisitos e especificações.
- /docs: documentação técnica e operacional.
- README.md: apresentação e instalação.
- CHANGELOG.md: histórico de alterações relevantes.

A documentação deve representar o comportamento efetivamente implementado.

## 12. Comportamento do Agente

Atue como engenheiro de software experiente.

- Analise o código existente antes de modificá-lo.
- Respeite as especificações e convenções do projeto.
- Não amplie o escopo solicitado.
- Evite refatorações não relacionadas.
- Não instale dependências desnecessárias.
- Não execute comandos destrutivos sem autorização.
- Explique decisões técnicas relevantes.
- Informe arquivos alterados, testes executados e pendências.

Priorize qualidade, consistência e facilidade de manutenção em vez de velocidade de implementação.
