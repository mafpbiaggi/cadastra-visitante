# Changelog

Todas as alterações relevantes deste projeto serão documentadas neste arquivo. O formato baseia-se no [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), e este projeto segue o [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [v2.0.1]

### Adicionado
- Campo `record_source` no VisitanteModel para definir a origem do cadastro na base de dados

## [v2.0.0]

### Alterado
- Arquivos da aplicação reorganizados para diretório `build/`
- Atualização do PHP 8.3 para o 8.5.14
- Constante PDO atualizada de `PDO::MYSQL_ATTR_INIT_COMMAND` para `PDO\MYSQL::ATTR_INIT_COMMAND` (PHP 8.5+)
- Campos do formulário renomeados para integrar com nova aplicação externa
- Imagem Docker configurada com usuário não-root para segurança

### Adicionado
- Arquivo `.github/Contributing.md` com diretrizes de contribuição
- Novos workflows do GitHub Actions para CI/CD (`pull_request.yml`, `push_main.yml`, `build.yml`, `changes.yml`, `environment_test.yml`, `publish.yml`, `release.yml`, `scan.yml`)
- Healthcheck no container Docker para verificação de saúde
- Automação de deploy com Ansible (`ansible/`)
- Scripts de teste para validação de imagem e ambiente (`tests/`)
- Verificação automática de versões das actions com `dependabot.yml`
- Instalação de dependências via Composer no Dockerfile
  
### Removido
- Workflows legados (`cd.yml` e `docker-build.yml`)
- Script de deploy legado (`deploy/deploy.sh`)

### Corrigido
- Definição de variável de ambiente no Dockerfile (corrigido de `ENV key value` para `ENV key=value`)

[Unreleased]: https://github.com/mafpbiaggi/sgi/compare/1.0.0...HEAD
[v2.0.0]: https://github.com/mafpbiaggi/sgi/releases/tag/v2.0.0
[v2.0.1]: https://github.com/mafpbiaggi/sgi/releases/tag/v2.0.1
