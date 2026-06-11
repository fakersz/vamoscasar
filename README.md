# Vamos Casar!

Aplicacao simples para lista de casamento digital com contribuicoes via PIX, painel administrativo e aprovacao manual de mensagens/contribuicoes.

## Capturas de tela

<table>
  <tr>
    <td><img src="img/foto%20(1).jpeg" alt="Pagina inicial do Vamos Casar" width="100%"></td>
    <td><img src="img/foto%20(2).jpeg" alt="Hero da pagina publica" width="100%"></td>
  </tr>
  <tr>
    <td><img src="img/foto%20(3).jpeg" alt="Secao de apresentacao" width="100%"></td>
    <td><img src="img/foto%20(4).jpeg" alt="Meta de contribuicoes" width="100%"></td>
  </tr>
  <tr>
    <td><img src="img/foto%20(5).jpeg" alt="Opcoes de contribuicao PIX" width="100%"></td>
    <td><img src="img/foto%20(6).jpeg" alt="Modal de contribuicao" width="100%"></td>
  </tr>
  <tr>
    <td><img src="img/foto%20(7).jpeg" alt="Tela de obrigado" width="100%"></td>
    <td><img src="img/foto%20(8).jpeg" alt="Login administrativo" width="100%"></td>
  </tr>
  <tr>
    <td><img src="img/foto%20(9).jpeg" alt="Dashboard administrativo" width="100%"></td>
    <td><img src="img/foto%20(10).jpeg" alt="Indicadores do painel" width="100%"></td>
  </tr>
  <tr>
    <td><img src="img/foto%20(11).jpeg" alt="Lista de contribuicoes" width="100%"></td>
    <td><img src="img/foto%20(12).jpeg" alt="Acoes de moderacao" width="100%"></td>
  </tr>
  <tr>
    <td><img src="img/foto%20(13).jpeg" alt="Configuracoes de metas" width="100%"></td>
    <td><img src="img/foto%20(14).jpeg" alt="Formulario de textos e PIX" width="100%"></td>
  </tr>
  <tr>
    <td><img src="img/foto%20(15).jpeg" alt="Visualizacao final do sistema" width="100%"></td>
    <td></td>
  </tr>
</table>

## Tecnologias utilizadas

- PHP 8+
- PostgreSQL
- PDO com prepared statements
- HTML, CSS e JavaScript puro
- Sem framework PHP obrigatorio

## Estrutura

```text
vamoscasar/
  admin/              Painel administrativo
  config/             Conexao, autenticacao e helpers
  img/                Capturas de tela para documentacao
  public/             Paginas publicas e assets
  sql/schema.sql      Estrutura inicial do banco
  .env.example        Exemplo de configuracao
```

## Instalacao

Clone o projeto e aponte o servidor web para a pasta `public/`.

```bash
git clone https://github.com/seu-usuario/vamoscasar.git
cd vamoscasar
cp .env.example .env
```

Crie o banco PostgreSQL:

```sql
CREATE USER vamoscasar WITH PASSWORD 'senha';
CREATE DATABASE vamoscasar OWNER vamoscasar;
```

Importe o schema:

```bash
psql -h localhost -U vamoscasar -d vamoscasar -f sql/schema.sql
```

## Configuracao

Edite o arquivo `.env` com os dados do seu ambiente:

```env
APP_NAME=VamosCasar
APP_ENV=production
APP_URL=https://seu-dominio.com
ADMIN_URL=https://admin.seu-dominio.com

DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=vamoscasar
DB_USERNAME=usuario
DB_PASSWORD=senha

MAIL_HOST=smtp.exemplo.com
MAIL_PORT=587
MAIL_USERNAME=email@exemplo.com
MAIL_PASSWORD=sua_senha

PIX_KEY=pix@exemplo.com
```

O arquivo `.env` contem dados privados e nao deve ser versionado.

## Admin

O schema publico nao cria usuario administrativo padrao. Crie um usuario diretamente no banco usando um hash gerado pelo PHP:

```bash
php -r "echo password_hash('sua-senha-forte', PASSWORD_DEFAULT) . PHP_EOL;"
```

Depois insira o usuario:

```sql
INSERT INTO usuarios_admin (nome, email, senha_hash)
VALUES ('Administrador', 'exemplo@email.com', 'HASH_GERADO_AQUI');
```

## Executar localmente

Com PHP instalado, voce pode servir a aplicacao localmente:

```bash
php -S localhost:8000 -t public
```

Acesse:

```text
http://localhost:8000
```

Para o painel administrativo em desenvolvimento, use:

```text
http://localhost:8000/admin/login.php
```

Em producao, configure seu servidor web para servir `public/` como raiz publica e proteger arquivos fora dessa pasta.

## Seguranca

- Queries usam PDO e prepared statements.
- Saidas HTML usam escaping com `htmlspecialchars`.
- Acoes sensiveis usam POST e token CSRF.
- O painel admin e protegido por sessao.
- Contribuicoes entram como `pendente` e so aparecem publicamente apos aprovacao.
- Credenciais devem ficar em `.env` ou variaveis de ambiente.

## Licenca

Este projeto esta licenciado sob a licenca MIT.
