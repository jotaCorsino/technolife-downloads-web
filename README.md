# Technolife — Central de Links

**Piloto operacional — etapa 06 encerrada:** instalação, mensagem 401 genérica e limpeza nominal cPanel/Stardust comprovadas; versão anterior removida por decisão do responsável. Aceite geral declarado; verificações autenticadas individuais seguem como ressalva para QA integrado. Próximo bloco: integração progressiva, etapa 07. PRs funcionais ainda abertas.

**Piloto:** mensagem 401 genérica aplicada e testada; limpeza cPanel e Stardust concluída.

**Retenção:** versões anteriores removidas conforme decisão do responsável; limpeza nominal PASS.

**Aceite geral informado; limpeza residual do piloto pendente.** Verificações manuais individuais não comprovadas; rollback preservado.

**Portal e Links instalados — 01/12/2026:** ativação e smoke HTTP inicial PASS; QA autenticado e limpeza residual pendentes. Raiz privada comum `technolife-hub/`; Recorrências preservada. Não confundir instalação com homologação ou merge.

Evidência: [roadmap](docs/03-ROADMAP.md).

**Topologia física — decisão expressa do responsável (01/12/2026):** a raiz comum é `technolife-hub/`, com seis diretórios irmãos e nomes exatos: `hub/`, `relatorio-atendimento/`, `relatorio-hardware/`, `recorrencias/`, `docs/`, `links/`. Substitui a nomenclatura anterior `technolife-sistemas/` e a proposta de diretórios privados independentes para novas instalações. Manter raiz privada fora das webroots (destino pretendido `$HOME/technolife-hub/`, sujeito à confirmação de isolamento já prevista), pontos web mínimos e URLs existentes até decisão de compatibilidade. Não confundir a raiz física com a URL `/hub/`; `hub/` é apenas um dos seis componentes. Aplicar a estrutura ao piloto Portal/Links antes de instalar, antecipando somente a parte necessária de 08B, preservando o restante do planejamento. Não mover Recorrências em produção, cron, banco, configuração ou rotas nesta entrega; demais sistemas serão reorganizados por escopo nominal e preservação de dados/rollback. Instrução anterior de criar pasta de upload `hub-links-operacional-20261201` e instalar `technolife-portal-private/` independente fica suspensa; não presumir execução. Os três ZIPs anteriores e QA permanecem evidência dos bytes testados, mas os dois ZIPs do Portal têm destino privado incompatível com esta decisão. Não ativar esses ZIPs até corrigir o delta de localização/integração, sem refazer autenticação, shell, scanner ou QA válido. Nenhuma alteração no servidor ou merge nesta revisão.

**QA focal e empacotamento operacional concluídos — 01/12/2026:** retorno do responsável no Stardust (`joao@stardust`), Portal `ee2f7ba95f297cb89c0e57e298f63fd6f4733a84`, fornecedor `0be6b3a03a52bb4928920aca2405becfc3ffe15b`: `FONTES_REAPROVEITADAS=PASS`, `PACOTE_PORTAL_E_SINTAXE=PASS`, `FORNECEDOR_DELTA=PASS`, `PILOTO_OPERACIONAL_PACOTES=PASS`. SHA256: portal-publico.zip `345bb46a49b54052c4586469c2c6c89c82eb4fc5dd09842fa5c5201d1ce4dca8`; portal-privado.zip `c8954eca8544b759ec28a6f40cce58c3005d9a203c8a87db9cd32e91bc8dbc52`; central-links-publico.zip `8e0548420c0f85333abc9325e0f808fc165e1e2a03e2fd37d467d48ad22a9619` (idêntico ao ZIP público homologado em laboratório). Pacotes em `/home/joao/hub-links-operacional-20261201`; worktrees temporários sob trap de remoção, sem pós-check reportado. QA local com fixtures, não prova runtime HTTP autenticado, logout, UX real ou produção. Próximo: upload/extrair os três ZIPs via File Manager em uma única área privada nominal `/home/tech2612/hub-links-operacional-20261201`, sem extrair na webroot; conferência do conteúdo, ativação com rollback da Central de Links, preservar scanner/config e HESK/Recorrências/downloads; limpeza nominal de ZIPs/área de trabalho após QA e retenção explícita apenas de rollback necessário. Não repetir QA, build ou prova isolada STAFF. Instalação autorizada, ainda não executada; merge não autorizado.

**Atualização operacional autorizada — 01/12/2026:** responsável autorizou C2 na Central de Links pública e integração interna de leitura a STAFF autenticados no Portal, preservando a fonte de downloads e a modalidade pública independente. Reaproveitar exatamente o candidato testado `0be6b3a03a52bb4928920aca2405becfc3ffe15b` (código de `9547e62be0412913a991616b3f9df8494323958d`) e builder DEP-001; nenhuma mudança de código do fornecedor nesta atualização documental. Scanner/config reais preservados; não habilitar métrica pública, Portal consulta o contrato no contexto autenticado. [Candidato Portal e empacotamento](https://github.com/jotaCorsino/technolife-portal/commit/ee2f7ba95f297cb89c0e57e298f63fd6f4733a84). QA focal do delta e ZIPs pendentes de execução; instalação e homologação real pendentes. Deploy manual pelo File Manager, preservação do rollback, limpeza nominal. Recorrências em produção intocado. Sem merge implícito.

**Homologação do piloto integrado em laboratório — 01/12/2026:** responsável declarou “aprovado, é isso ai” após executar `PILOTO_LINKS_INTEGRADO=PASS` e `PILOTO_LINKS_CHECKS=22/22 PASS` no Stardust, Portal `a56c9f814d9f25b39d3717db559f28c95aa821f3`, Links `9547e62be0412913a991616b3f9df8494323958d`. Evidência de terminal: integridade 7 controles incluindo oito blobs C2, sintaxe PHP index/catalog e JS overlay, interface PHP PASS, ZIP público íntegro SHA256 `8e0548420c0f85333abc9325e0f808fc165e1e2a03e2fd37d467d48ad22a9619`, ZIP privado idêntico ao homologado `45d95660431ea18d9b09999b118f319eb9ff479fb298988b599cb0017b14c8ea`, modalidade interna 404 por padrão, paridade HTML público/interno para três arquivos, vazio e fonte ausente; indicador/contagem, query ignorada, zero/falha distintos. Chromium 158.0.8127.88: quatro cenários (320/1440 × claro/escuro) PASS para indicador, navegação, catálogo, marca, busca, URL, clipboard, reflow; quinto cenário falha HTTP visível PASS. Não somar testes já reutilizados (scanner 9 grupos, busca/cópia 2/2, contrato Node 5/5 e HTTP focal 16/16). Aceite visual humano geral explícito; zoom real 200% não confirmado isoladamente, não inferir prova. Shell comum e renderização compartilhada aprovados como modelo de composição. Dados de teste apenas; não comprova autenticação real, origem, ACL, cPanel, release ou publicação. Etapa 06 ainda aguarda D03/D07 e autorização de ambiente. Próximo: inventário focal somente leitura de identidade/origem/topologia, condicionado à autorização específica, sem repetir QA válido nem antecipar migração. Não avançar 07 como integração operacional concluída. PRs permanecem abertas.

**Composição interna — implementação do fornecedor (01/12/2026):** `renderLinksCatalog()` centraliza a seção original, chamada tanto pela página pública quanto pelo modo de inclusão PHP selecionado exclusivamente por constante do chamador (`TECHNOLIFE_LINKS_CATALOG_REQUEST`). Nenhuma rota interna pública nova, nenhuma seleção por query/header/cookie. Chamador operacional deve validar identidade/origem; laboratório isolado pelo Portal. Scanner, métrica, app.js, estilos públicos, kit C2 e configuração preservados. Delta requer regressão da página PHP, paridade HTML do catálogo interno/público, estados/escape, indicador e pacote público revalidado; pacote privado e QA de scanner/JS previamente aprovados permanecem. Sem merge/deploy.

**Direção corrigida pelo responsável (01/12/2026):** Links Úteis terá modalidade interna no shell visual comum do Portal, preservando o catálogo público independente sem menu privado. Reutilizar a renderização e a lógica existentes, incluindo scanner, busca, cópia, URL direta, estados e requisitos; não duplicar o sistema, introduzir CRUD ou alterar backend/dados por conveniência. C2 vigente e composição global do Portal são referências complementares. Delta de composição interna em laboratório com fixtures pendente; QA focal, regressão e ZIPs aprovados permanecem válidos nos SHAs testados. QA de navegador anterior não comprova experiência integrada. Integração real condicionada a D03/D07, sem publicação. [Diretriz D01 no Hub](https://github.com/jotaCorsino/technolife-hub/blob/0e335c6360c51ab6ea2650044c7c6896183a732d/fases/HUB-PORTAL-001-ARQUITETURA.md#d01--composição-modular).

Catálogo automático de downloads, somente leitura, com busca e cópia de URLs. PHP, HTML/CSS e JavaScript nativo; sem login, banco ou cadastro de arquivos.

_Atualizado em 01/12/2026 · Adequação anterior #5 integrada; CONT-001/NOM-001 homologados em 01/12/2026, vigentes após integração #7._

## Situação atual

| Indicador | Situação |
| --- | --- |
| **Primeira versão** | MVP e DEP-001 homologados em 09/10/2026; operação de listagem, cópia e download confirmada pelo responsável |
| **Agora** | Piloto Links Úteis: C2 e agregado P0 implementados em candidata da etapa 06; QA focal PHP/HTTP aprovado (16/16 HTTP); QA do delta 22/22 PASS e composição interna homologada em laboratório; D03/D07 pendentes, produção preservada |
| **Quanto falta** | Nenhuma pendência do MVP registrada. Evolução visual futura por gate próprio |
| **Adequação metodológica** | Adequação 5D homologada; vigência após integração #7. [Registro](docs/03-ROADMAP.md#adequacao-metodologica--continuidade-e-nomenclatura) |
| **Próximo passo** | Validação autorizada de identidade/origem do [piloto Links Úteis](docs/PILOTO-LINKS-UTEIS.md), preservando D03 e gates de publicação |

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


**QA focal local em 01/12/2026:** PHP 8.4.24, três blobs Git conferidos (index.php `7ad9f77b5cfc4b42c11b62bd283ae334395544e4`, metric.php `9db0fd88e8892fd9e2a802b074b35da5cb1301f4`, scanner `afaec68c6c3381815509a4ab2183873f8cf9dd70`), sintaxe 3/3 PASS; HTTP loopback 16/16 PASS, fixtures exclusivamente fictícias. Contagem e HTML com quatro arquivos elegíveis; filtros de dotfiles, subpastas e symlinks, escape e URL codificada, zero observado, 403/405/503, atualização por inclusão/retirada, query ignorada, no-store/nosniff/sem CORS, contrato mínimo e 404 de arquivos privados verificados. Nenhum cPanel ou arquivo real inspecionado; regressão de interface, pacote, navegador e aceite pendentes.


**QA residual no Stardust (01/12/2026):** evidência terminal do responsável no Portal `34de39d8865b36a63ea77a3a438d821952f71889`, fornecedor `9b0a624e72304c2623386b02d961619297bf2ade`: 7/7 controles de integridade (incluindo oito blobs C2), scanner 9 grupos PASS, interface PHP PASS, Node busca/cópia 2/2 PASS, ZIPs público/privado 2/2 PASS. SHA256 público `991777972f1e8c282175577c5ae82335e8395ef3c784d19f82d07df31211eddf`, privado `45d95660431ea18d9b09999b118f319eb9ff479fb298988b599cb0017b14c8ea`; geração temporária, sem publicação. Interrupção antes de iniciar navegador: `ModuleNotFoundError: No module named 'playwright'` no Python global. Reutilizar Playwright 1.65.2 em venv temporário e Chrome local, executar somente navegador/zoom/aceite; nenhum defeito funcional demonstrado por essa interrupção. D03/D07 preservados.
