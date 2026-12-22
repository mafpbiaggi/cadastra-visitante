# Cadastra Visitante

[![Full CI/CD](https://github.com/mafpbiaggi/cadastra-visitante/actions/workflows/push_main.yml/badge.svg?branch=main)](https://github.com/mafpbiaggi/cadastra-visitante/actions/workflows/push_main.yml)
[![Release](https://img.shields.io/badge/Release-v2.0.1-blue)](https://github.com/mafpbiaggi/cadastra-visitante/releases/tag/v2.0.1)
[![Imagem Docker](https://img.shields.io/badge/Imagem%20Docker-v2.0.1-orange)](https://github.com/mafpbiaggi/cadastra-visitante/pkgs/container/cadastra-visitante)
[![Quality Gate Status](https://sonarcloud.io/api/project_badges/measure?project=mafpbiaggi_cadastra-visitante&metric=alert_status)](https://sonarcloud.io/summary/new_code?id=mafpbiaggi_cadastra-visitante)

Aplicação web para cadastro de visitantes a um estabelecimento. Desenvolvida como complemento a um sistema externo,
utilizando o banco de dados desse sistema para persistência dos dados.

> **Atenção:** esta aplicação não gerencia o banco de dados. Ela espera que a tabela `visitors`
> já exista com a estrutura correta. Caso queira executá-la de forma independente,
> será necessário criar o banco de dados e a tabela manualmente.
> Consulte a seção [Uso independente](#uso-independente) para mais detalhes.

## Requisitos

- Docker
- Docker Compose

## Estrutura do projeto

```
cadastra-visitante/
├── .github/                 # Workflows e configurações de CI/CD do GitHub
├── ansible/                 # Automatização do deploy
├── build/                   # Código da aplicação
├── docker/                  # Configurações Docker
│   ├── .env.example         # Modelo de variáveis de ambiente
│   ├── Dockerfile
│   └── docker-compose.yaml
├── tests/                   # Scripts auxiliares para testes de ambiente e saúde
├── LICENSE
├── CHANGELOG.md             # Histórico de mudanças do projeto
└── README.md                # Documentação principal do repositório
```

## Instalação

**1. Clone o repositório:**

```bash
git clone https://github.com/mafpbiaggi/cadastra-visitante.git
cd cadastra-visitante
```

**2. Configure as variáveis de ambiente:**

```bash
cp docker/.env.example docker/.env
```

Edite o arquivo `docker/.env` com os valores do seu ambiente:

```env
# Imagem Docker
IMAGE_NAME=
PRIMARY_NETWORK=
SECONDARY_NETWORK=

# Banco de dados
DB_HOST=
DB_PORT=
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

# Porta que a aplicação vai expor
PORT_MAPPING=
```
> Esse projeto usa duas redes por uma necessidade específica. Caso não precise disso, altere as variáveis de ambiente e arquivo docker-compose.yml.

**3. Crie a imagem:**

```bash
cd docker
docker built -t cadastra-visitante:<tag> -f Dockerfile ../build
```

**4. Execute o container:**

```bash
cd docker
docker compose up -d
```

A aplicação estará disponível em `http://localhost:{PORT_MAPPING}`.

## Uso independente

Se você não possui o sistema externo e deseja executar a aplicação de forma independente,
crie o banco de dados e a tabela `visitors` com a seguinte estrutura:

```sql
CREATE TABLE visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visit_date DATE NOT NULL,
    name VARCHAR(50) NOT NULL,
    age INT NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    attends_church VARCHAR(70),
    prayer_request VARCHAR(70),
    referral_source VARCHAR(100) NOT NULL,
    referral_source_other VARCHAR(50),
    referral_source_social_media VARCHAR(50),
    record_source INT,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
);
```

## Dados do Desenvolvedor

**Nome**: Marco Aurélio Biaggi ([@mafpbiaggi](https://github.com/mafpbiaggi)).
