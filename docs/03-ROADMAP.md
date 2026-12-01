# 03 — Roadmap e acompanhamento

**Retenção corrigida pelo responsável — 01/12/2026:** “nós não vamos manter versão anterior nenhuma”. Para o piloto Links/Portal, autoriza remover a cópia pública substituída (`hub/.deploy/links-anterior` ou `links/.rollback-20261201` se a limpeza anterior tiver sido executada), ZIPs e extratos de instalação, e leitor/configuração antigos `technolife-links-private` somente após provar equivalência da configuração e scanner ativos, classificação nominal do conteúdo e independência da instalação atual. Não criar backup permanente de versão anterior. Manter apenas código/configuração ativos na estrutura comum, histórico Git e evidências; risco aceito de perder rollback imediato da versão anterior no servidor. Não estender exclusão a backups de dados, downloads, HESK, Recorrências ou outros sistemas. Não repetir ativação; pós-check HTTP focal. Limpeza ainda não comprovada.

**Aceite geral de continuidade — 01/12/2026:** após instalação PASS e solicitação de quatro verificações no navegador (dashboard, catálogo, pesquisa/cópia/abertura e logout), responsável respondeu “otimo, vamos continuar”. Aceite geral declarado; nenhum resultado individual ou captura apresentado. Não atribuir PASS técnico independente a esses controles; preservar a limitação em 08/08A. Encerramento do piloto: limpeza nominal dos três ZIPs e cópia extraída privada em cPanel e Stardust; preservar rollback público anterior em `technolife-hub/links/.rollback-20261201` e leitor/configuração anteriores no caminho original até decisão de retenção e avaliação de dependências. Não tocar em instalações ativas, bancos, cron, HESK, downloads ou Recorrências. Operação de limpeza pendente de retorno do operador; merge não autorizado.

**Instalação real e smoke HTTP inicial — 01/12/2026:** Operador em `tech2612@pro114` retornou `EXTRACAO=PASS` e `ATIVACAO_HUB_LINKS=PASS` via HUB_ATIVAR_R2: três SHA256 e conteúdo extraído conferidos, `DEPENDENCIAS=PASS`, `LOCALIZADORES=PASS` (blob do fornecedor adaptado `a046044b570991a6bd7396065d38bc95c4eb3723`), lint PHP 14/14, `CATALOGO_PUBLICO=PASS`, três rotas hub 401 sem sessão, POST 405, métrica pública 403 e dois assets 200 (asserts do script superados), `ROLLBACK_PRESERVADO=PASS`. Portal e Links instalados na raiz privada `technolife-hub/hub` e `technolife-hub/links`, entradas públicas `/hub/` e `/links/`; scanner e configuração copiados do fornecedor anterior sem modificar a fonte, downloads e Recorrências fora do escopo de escrita. Primeira tentativa interrompida antes de qualquer instalação por ausência de extração; unzip no estágio privado resolveu. Nome de cookie STAFF não registrado; jamais registrar valor. Limitação: prova HTTP inicial não comprova navegação autenticada, igualdade de agregado/catalogo, busca/cópia, logout ou aceite humano. Rollback anterior e ZIPs/estágio permanecem até validação funcional e limpeza nominal; não repetir deploy.

**Topologia física — decisão expressa do responsável (01/12/2026):** a raiz comum é `technolife-hub/`, com seis diretórios irmãos e nomes exatos: `hub/`, `relatorio-atendimento/`, `relatorio-hardware/`, `recorrencias/`, `docs/`, `links/`. Substitui a nomenclatura anterior `technolife-sistemas/` e a proposta de diretórios privados independentes para novas instalações. Manter raiz privada fora das webroots (destino pretendido `$HOME/technolife-hub/`, sujeito à confirmação de isolamento já prevista), pontos web mínimos e URLs existentes até decisão de compatibilidade. Não confundir a raiz física com a URL `/hub/`; `hub/` é apenas um dos seis componentes. Aplicar a estrutura ao piloto Portal/Links antes de instalar, antecipando somente a parte necessária de 08B, preservando o restante do planejamento. Não mover Recorrências em produção, cron, banco, configuração ou rotas nesta entrega; demais sistemas serão reorganizados por escopo nominal e preservação de dados/rollback. Instrução anterior de criar pasta de upload `hub-links-operacional-20261201` e instalar `technolife-portal-private/` independente fica suspensa; não presumir execução. Os três ZIPs anteriores e QA permanecem evidência dos bytes testados, mas os dois ZIPs do Portal têm destino privado incompatível com esta decisão. Não ativar esses ZIPs até corrigir o delta de localização/integração, sem refazer autenticação, shell, scanner ou QA válido. Nenhuma alteração no servidor ou merge nesta revisão.

**QA focal e empacotamento operacional concluídos — 01/12/2026:** retorno do responsável no Stardust (`joao@stardust`), Portal `ee2f7ba95f297cb89c0e57e298f63fd6f4733a84`, fornecedor `0be6b3a03a52bb4928920aca2405becfc3ffe15b`: `FONTES_REAPROVEITADAS=PASS`, `PACOTE_PORTAL_E_SINTAXE=PASS`, `FORNECEDOR_DELTA=PASS`, `PILOTO_OPERACIONAL_PACOTES=PASS`. SHA256: portal-publico.zip `345bb46a49b54052c4586469c2c6c89c82eb4fc5dd09842fa5c5201d1ce4dca8`; portal-privado.zip `c8954eca8544b759ec28a6f40cce58c3005d9a203c8a87db9cd32e91bc8dbc52`; central-links-publico.zip `8e0548420c0f85333abc9325e0f808fc165e1e2a03e2fd37d467d48ad22a9619` (idêntico ao ZIP público homologado em laboratório). Pacotes em `/home/joao/hub-links-operacional-20261201`; worktrees temporários sob trap de remoção, sem pós-check reportado. QA local com fixtures, não prova runtime HTTP autenticado, logout, UX real ou produção. Próximo: upload/extrair os três ZIPs via File Manager em uma única área privada nominal `/home/tech2612/hub-links-operacional-20261201`, sem extrair na webroot; conferência do conteúdo, ativação com rollback da Central de Links, preservar scanner/config e HESK/Recorrências/downloads; limpeza nominal de ZIPs/área de trabalho após QA e retenção explícita apenas de rollback necessário. Não repetir QA, build ou prova isolada STAFF. Instalação autorizada, ainda não executada; merge não autorizado.

**Atualização operacional autorizada — 01/12/2026:** responsável autorizou C2 na Central de Links pública e integração interna de leitura a STAFF autenticados no Portal, preservando a fonte de downloads e a modalidade pública independente. Reaproveitar exatamente o candidato testado `0be6b3a03a52bb4928920aca2405becfc3ffe15b` (código de `9547e62be0412913a991616b3f9df8494323958d`) e builder DEP-001; nenhuma mudança de código do fornecedor nesta atualização documental. Scanner/config reais preservados; não habilitar métrica pública, Portal consulta o contrato no contexto autenticado. [Candidato Portal e empacotamento](https://github.com/jotaCorsino/technolife-portal/commit/ee2f7ba95f297cb89c0e57e298f63fd6f4733a84). QA focal do delta e ZIPs pendentes de execução; instalação e homologação real pendentes. Deploy manual pelo File Manager, preservação do rollback, limpeza nominal. Recorrências em produção intocado. Sem merge implícito.

**Homologação do piloto integrado em laboratório — 01/12/2026:** responsável declarou “aprovado, é isso ai” após executar `PILOTO_LINKS_INTEGRADO=PASS` e `PILOTO_LINKS_CHECKS=22/22 PASS` no Stardust, Portal `a56c9f814d9f25b39d3717db559f28c95aa821f3`, Links `9547e62be0412913a991616b3f9df8494323958d`. Evidência de terminal: integridade 7 controles incluindo oito blobs C2, sintaxe PHP index/catalog e JS overlay, interface PHP PASS, ZIP público íntegro SHA256 `8e0548420c0f85333abc9325e0f808fc165e1e2a03e2fd37d467d48ad22a9619`, ZIP privado idêntico ao homologado `45d95660431ea18d9b09999b118f319eb9ff479fb298988b599cb0017b14c8ea`, modalidade interna 404 por padrão, paridade HTML público/interno para três arquivos, vazio e fonte ausente; indicador/contagem, query ignorada, zero/falha distintos. Chromium 158.0.8127.88: quatro cenários (320/1440 × claro/escuro) PASS para indicador, navegação, catálogo, marca, busca, URL, clipboard, reflow; quinto cenário falha HTTP visível PASS. Não somar testes já reutilizados (scanner 9 grupos, busca/cópia 2/2, contrato Node 5/5 e HTTP focal 16/16). Aceite visual humano geral explícito; zoom real 200% não confirmado isoladamente, não inferir prova. Shell comum e renderização compartilhada aprovados como modelo de composição. Dados de teste apenas; não comprova autenticação real, origem, ACL, cPanel, release ou publicação. Etapa 06 ainda aguarda D03/D07 e autorização de ambiente. Próximo: inventário focal somente leitura de identidade/origem/topologia, condicionado à autorização específica, sem repetir QA válido nem antecipar migração. Não avançar 07 como integração operacional concluída. PRs permanecem abertas.

**Composição interna — implementação do fornecedor (01/12/2026):** `renderLinksCatalog()` centraliza a seção original, chamada tanto pela página pública quanto pelo modo de inclusão PHP selecionado exclusivamente por constante do chamador (`TECHNOLIFE_LINKS_CATALOG_REQUEST`). Nenhuma rota interna pública nova, nenhuma seleção por query/header/cookie. Chamador operacional deve validar identidade/origem; laboratório isolado pelo Portal. Scanner, métrica, app.js, estilos públicos, kit C2 e configuração preservados. Delta requer regressão da página PHP, paridade HTML do catálogo interno/público, estados/escape, indicador e pacote público revalidado; pacote privado e QA de scanner/JS previamente aprovados permanecem. Sem merge/deploy.

**Direção corrigida pelo responsável (01/12/2026):** Links Úteis terá modalidade interna no shell visual comum do Portal, preservando o catálogo público independente sem menu privado. Reutilizar a renderização e a lógica existentes, incluindo scanner, busca, cópia, URL direta, estados e requisitos; não duplicar o sistema, introduzir CRUD ou alterar backend/dados por conveniência. C2 vigente e composição global do Portal são referências complementares. Delta de composição interna em laboratório com fixtures pendente; QA focal, regressão e ZIPs aprovados permanecem válidos nos SHAs testados. QA de navegador anterior não comprova experiência integrada. Integração real condicionada a D03/D07, sem publicação. [Diretriz D01 no Hub](https://github.com/jotaCorsino/technolife-hub/blob/0e335c6360c51ab6ea2650044c7c6896183a732d/fases/HUB-PORTAL-001-ARQUITETURA.md#d01--composição-modular).

## Estado homologado em 09/10/2026

**Marco de entrega solicitado às 14h12:** disponibilizar a Central de Links para os técnicos **até 15h de 09/10/2026 (America/Sao_Paulo)**, no endereço **`https://suporte.technolife.net.br/links/`**, criando a subpasta `links/` no domínio. Prazo prioritário, condicionado à segurança do deploy. Ver [DEP-001](../tasks/DEP-001-IMPLANTACAO-CPANEL.md).

**Escopo simplificado:** catálogo automático, apenas leitura, sem autenticação ou persistência própria. **INIT-001, BOOT-001, SCAN-001, UI-001 e QA-001 homologadas. PR #3 integrado à `main`. A [Fase A da DEP-001](07-PREPARACAO-DEP-001.md) foi homologada e integrada pelo PR #4. **Fase B instalada manualmente; o responsável confirmou operação de listagem, cópia e download após correção de sintaxe do `config.php`.** O inventário público foi autorizado, exceto `.htaccess`. **Os testes HTTP retornaram `/links/` 200, `.htaccess` 403 e caminhos de leitor/configuração privados 404.** O responsável confirmou funcionamento normal do HESK e homologou o encerramento da DEP-001 em 09/10/2026.

| Ordem | ID | Entrega | Estado |
| --- | --- | --- | --- |
| 0 | INIT-001 | Fundação documental e revisão de escopo | 🟢 Concluído — aprovado |
| 1 | BOOT-001 | Vincular a pasta local ao GitHub com segurança | 🟢 Concluído — homologado |
| 2 | [SCAN-001](../tasks/SCAN-001-LEITOR-DOWNLOADS.md) | Leitor PHP da pasta de downloads, filtro e URLs seguras | 🟢 Concluído — homologado, PR #1 integrado |
| 3 | [UI-001](../tasks/UI-001-INTERFACE-CATALOGO.md) | Página responsiva, busca e botão de copiar | 🟢 Concluído — homologado, PR #2 integrado |
| 4 | [QA-001](../tasks/QA-001-VALIDACAO-MVP.md) | Testes funcionais, segurança e preparação de implantação | 🟢 Concluído — homologado, PR #3 integrado |
| 5 | [DEP-001](../tasks/DEP-001-IMPLANTACAO-CPANEL.md) | Validar exposição pública e implantar no cPanel | 🟢 Concluído — homologado em 09/10/2026 |

**Legenda:** ⚪ Não iniciado · 🟡 Em andamento · 🔵 Em validação/aguardando homologação · 🟢 Concluído (homologado) · 🟠 Pausado. A conclusão técnica não equivale à homologação humana.

Não há tarefas de CRUD, sessão STAFF, cadastro de links nem banco de dados. Essas frentes foram **canceladas por simplificação do escopo** antes de qualquer implementação.

## Prioridade histórica da entrega de 09/10/2026

1. Finalizar QA-001 e obter evidências e homologação humana.
2. Homologar e integrar PR de QA, se aprovado, preservando a `main`.
3. Confirmar o inventário publicável e a configuração viável no cPanel sem comprometer HESK, links existentes ou arquivos privados.
4. Após autorização explícita, realizar DEP-001, testar pesquisa/cópia/download em HTTPS e obter aceite operacional.

O prazo **não autoriza pular gates**, nem criar uma listagem pública de arquivos não liberados. Se algum item bloquear a publicação segura, registrar o impeditivo e o estado real até as 15h.

## Gates

**G0 — Documentação:** escopo, arquitetura, riscos, roadmap e BOOT-001 revisados.

**G1 — Bootstrap:** pasta local correta, remoto validado, `main` sincronizada, nenhuma funcionalidade implementada na inicialização.

**G2 — Leitura:** teste com pasta fictícia local; apenas arquivos permitidos; títulos e URLs formados corretamente; leitura falha tratada sem exposição de caminhos.

**G3 — Interface:** pesquisa e cópia funcionais, responsividade e feedback visual revisados.

**G4 — Segurança/publicação:** inspeção do diretório real para decidir se um **catálogo sem login pode ser público**; links, arquivo `.htaccess`, dotfiles, symlinks e erros tratados com segurança.

**G5 — Homologação/implantação:** validação do MVP, autorização humana para publicação e documentação final.

As tarefas são pequenas e independentes. Não avançar automaticamente de uma para outra.

## Estados das tarefas

`PLANEJADA` → `AUTORIZADA` → `EM_IMPLEMENTACAO` → `EM_VALIDACAO` → `AGUARDANDO_HOMOLOGACAO` → `CONCLUIDA`.

Qualquer mudança posterior de escopo deve ser registrada antes de implementada.

## Adequação HUB-EVO-001/08 — 27/11/2026

MVP e DEP-001 preservados, sem reiniciar gates. AGENTS e Modelo B homologados e integrados (#5), sem alteração de aplicação. SIS-EVO-001 futura e condicionada; catálogo público read-only permanece. Gate documental encerrado; nenhum teste ou deploy novo.


## Adequação metodológica — continuidade e nomenclatura

**01/12/2026 — candidata 5D:** [Hub #67](https://github.com/jotaCorsino/technolife-hub/pull/67), base `4591cfe2b8c8f277f367ece9ab9153850699d881`; [ÓRBITA `eb9db1c549e038a2197f2b1598c427ce8672ec27`](https://github.com/jotaCorsino/orbita-development-model/tree/eb9db1c549e038a2197f2b1598c427ce8672ec27) · [contrato de trabalho](https://github.com/jotaCorsino/orbita-development-model/blob/eb9db1c549e038a2197f2b1598c427ce8672ec27/onboarding/CONTRATO-DE-TRABALHO.md) · [política Hub `45b7deb584b4e4b9d4607fc4f4c3dd37d601a646`](https://github.com/jotaCorsino/technolife-hub/blob/45b7deb584b4e4b9d4607fc4f4c3dd37d601a646/governanca/POLITICA.md) · [Setup Sistemas `badf4d77f1f1124936c233967acb269fa9d1c3a3`](https://github.com/jotaCorsino/technolife-setup-sistemas/blob/badf4d77f1f1124936c233967acb269fa9d1c3a3/AGENTS.md). CONT-001 agrupa etapa e subetapas no mesmo chat (5A–5E no Hub); NOM-001 preserva contratos técnicos. Modelo B, MVP e DEP-001 homologados preservados; catálogo read-only sem login/banco. C1 vigente para adoção individual autorizada; não executar LINKS-EVO-001 nem alterar kit ou produto por esta adequação. Homologação documental autorizada pelo responsável em 01/12/2026; vigência após integração #7. README: ATUALIZADO.

**Aceite 5D — 01/12/2026:** responsável respondeu “pode continuar” à solicitação explícita de homologação e integração exclusivamente documental das seis PRs 5D. Candidata aceita `c9b5470592eb5c51c67d475a36b280a58a0d8836`, base `4591cfe2b8c8f277f367ece9ab9153850699d881`. Reconciliação limitada ao aceite e vigência, preservando provas anteriores (23/26 blobs, três Markdown), gates e operação. Merge apenas desta PR na main, sem adoção C1 ou execução LINKS-EVO-001. Confirmação pós-merge no GitHub e Hub #67.


## Piloto operacional de Links Úteis — HUB-PORTAL-001/06

Candidata C2 e agregado `links.available` implementados; QA local e aceite pendentes. Main/produção preservadas. [Contrato e limites](PILOTO-LINKS-UTEIS.md).


**QA focal local em 01/12/2026:** PHP 8.4.24, três blobs Git conferidos (index.php `7ad9f77b5cfc4b42c11b62bd283ae334395544e4`, metric.php `9db0fd88e8892fd9e2a802b074b35da5cb1301f4`, scanner `afaec68c6c3381815509a4ab2183873f8cf9dd70`), sintaxe 3/3 PASS; HTTP loopback 16/16 PASS, fixtures exclusivamente fictícias. Contagem e HTML com quatro arquivos elegíveis; filtros de dotfiles, subpastas e symlinks, escape e URL codificada, zero observado, 403/405/503, atualização por inclusão/retirada, query ignorada, no-store/nosniff/sem CORS, contrato mínimo e 404 de arquivos privados verificados. Nenhum cPanel ou arquivo real inspecionado; regressão de interface, pacote, navegador e aceite pendentes.


**QA residual no Stardust (01/12/2026):** evidência terminal do responsável no Portal `34de39d8865b36a63ea77a3a438d821952f71889`, fornecedor `9b0a624e72304c2623386b02d961619297bf2ade`: 7/7 controles de integridade (incluindo oito blobs C2), scanner 9 grupos PASS, interface PHP PASS, Node busca/cópia 2/2 PASS, ZIPs público/privado 2/2 PASS. SHA256 público `991777972f1e8c282175577c5ae82335e8395ef3c784d19f82d07df31211eddf`, privado `45d95660431ea18d9b09999b118f319eb9ff479fb298988b599cb0017b14c8ea`; geração temporária, sem publicação. Interrupção antes de iniciar navegador: `ModuleNotFoundError: No module named 'playwright'` no Python global. Reutilizar Playwright 1.65.2 em venv temporário e Chrome local, executar somente navegador/zoom/aceite; nenhum defeito funcional demonstrado por essa interrupção. D03/D07 preservados.
