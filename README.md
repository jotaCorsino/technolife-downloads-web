# Technolife — Central de Links

Catálogo automático de downloads, somente leitura, com busca e cópia de URLs. PHP, HTML/CSS e JavaScript nativo; sem login, banco ou cadastro de arquivos.

_Atualizado em 01/12/2026 · Adequação anterior #5 integrada; CONT-001/NOM-001 homologados em 01/12/2026, vigentes após integração #7._

## Situação atual

| Indicador | Situação |
| --- | --- |
| **Primeira versão** | MVP e DEP-001 homologados em 09/10/2026; operação de listagem, cópia e download confirmada pelo responsável |
| **Agora** | Piloto Links Úteis: C2 e agregado P0 implementados em candidata da etapa 06; QA/aceite pendentes, produção preservada |
| **Quanto falta** | Nenhuma pendência do MVP registrada. Evolução visual futura por gate próprio |
| **Adequação metodológica** | Adequação 5D homologada; vigência após integração #7. [Registro](docs/03-ROADMAP.md#adequacao-metodologica--continuidade-e-nomenclatura) |
| **Próximo passo** | QA local integrado do [piloto Links Úteis](docs/PILOTO-LINKS-UTEIS.md), preservando D03 e gates de publicação |

## Pendências

| Prioridade | O que falta | Próxima ação |
| --- | --- | --- |
| Futura | Avaliar adoção individual de C1, padrão homologado; sem aplicação automática | Não impor login, sidebar, banco ou refatoração |
| Operacional | Exposição pública de novos arquivos | Confirmar autorização de divulgação; não tratar URL obscura como controle de acesso |

## Evolução

| Marco | Resultado | Evidência |
| --- | --- | --- |
| INIT-001 / BOOT-001 | Fundação e ambiente vinculados | [Roadmap](docs/03-ROADMAP.md) |
| SCAN-001 / UI-001 | Leitor, busca e cópia homologados | [Leitura](tasks/SCAN-001-LEITOR-DOWNLOADS.md) · [Interface](tasks/UI-001-INTERFACE-CATALOGO.md) |
| QA-001 | Segurança e validações funcionais aprovadas | [QA](docs/06-RELATORIO-QA.md) |
| DEP-001 | Implantação e aceite operacional em 09/10, HTTP 200/403/404 nos escopos registrados, HESK preservado | [Preparação](docs/07-PREPARACAO-DEP-001.md) · [Roadmap](docs/03-ROADMAP.md) |

## Onde consultar

[Escopo](docs/01-ESCOPO.md) · [Arquitetura](docs/02-ARQUITETURA.md) · [Governança](docs/04-GOVERNANCA.md) · [Decisões](docs/05-DECISOES-E-RISCOS.md) · [QA](docs/06-RELATORIO-QA.md) · [Execução local e comandos aprovados no README anterior](https://github.com/jotaCorsino/technolife-downloads-web/blob/cfe912148435ec1bcffefc19b0559092db5bff9c/README.md#execução-local-com-arquivos-fictícios) · [AGENTS](AGENTS.md).

## Limites

Catálogo público apenas de arquivos autorizados: ignorar dotfiles, subpastas e symlinks, preservar escape/URL HTTPS e erros sem dados sensíveis. Sem autenticação própria, edição, upload, CRUD ou integração STAFF. A prova operacional de 09/10 é histórica, não nova inspeção da produção. Sem deploy ou adoção automática do kit nesta entrega.
