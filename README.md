# DumbFit Academia — Sistema de Gerenciamento

**Projeto A3 — Desenvolvimento de Sistemas**  
Grupo: Lucas Amaral Evangelista (22508120), Joao Victor de Sousa Pinto (22507078), Lucas Vieira

---

## Tecnologias

| Tecnologia | Versao | Uso |
|---|---|---|
| PHP | 7.4+ | Backend |
| MySQL | 5.7+ | Banco de dados |
| PDO | - | Acesso ao BD |
| FPDF | 1.86 | Geracao de PDF |
| Bootstrap Icons | 1.11.3 | Icones |
| Chart.js | 4.4.0 | Graficos |
| Plus Jakarta Sans | - | Fonte |

---

## Instalacao

### 1. Banco de dados
```sql
mysql -u root -p < database.sql
```

### 2. Configurar conexao
Edite `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'sua_senha');
define('DB_NAME', 'academia');
```

### 3. Instalar FPDF (necessario para relatorios PDF)
```bash
php setup.php
```
Ou baixe manualmente em [fpdf.org](http://www.fpdf.org) e coloque `fpdf.php` na pasta `fpdf/`.

### 4. Configurar servidor web
Apache/XAMPP: coloque a pasta `academia/` em `htdocs/`  
Nginx: configure o DocumentRoot apontando para a pasta  
PHP built-in: `php -S localhost:8000` dentro da pasta `academia/`

### 5. Acessar
```
http://localhost/
```
- Usuario: `admin`
- Senha: `admin123`

---

## Estrutura de Arquivos

```
academia/
├── index.php              # Login
├── logout.php             # Logout
├── dashboard.php          # Dashboard com graficos
├── alunos.php             # CRUD de Alunos
├── instrutores.php        # CRUD de Instrutores
├── modalidades.php        # CRUD de Modalidades
├── planos.php             # CRUD de Planos
├── matriculas.php         # CRUD de Matriculas
├── setup.php              # Instalador do FPDF
├── database.sql           # Schema + dados de exemplo
├── config/
│   └── db.php             # Conexao PDO com MySQL
├── includes/
│   ├── auth.php           # Verificacao de sessao
│   ├── header.php         # Layout: head + sidebar
│   └── footer.php         # Layout: fechamento + scripts
├── assets/
│   └── style.css          # Design system DumbFit
├── api/
│   ├── alunos.php         # REST: GET/POST/PUT/DELETE
│   ├── instrutores.php    # REST: GET/POST/PUT/DELETE
│   ├── modalidades.php    # REST: GET/POST/PUT/DELETE
│   ├── planos.php         # REST: GET/POST/PUT/DELETE
│   └── matriculas.php     # REST: GET/POST/PUT/DELETE
├── relatorios/
│   ├── index.php          # Pagina de relatorios
│   ├── pdf_alunos.php     # PDF: lista de alunos (FPDF)
│   ├── pdf_matriculas.php # PDF: lista de matriculas (FPDF)
│   └── pdf_financeiro.php # PDF: relatorio financeiro (FPDF)
└── fpdf/
    └── fpdf.php           # Biblioteca FPDF (instalar via setup.php)
```

---

## API REST

Todos os endpoints seguem o padrao REST com respostas JSON.

### Alunos — `GET /api/alunos.php`

| Metodo | URL | Descricao |
|---|---|---|
| GET | `/api/alunos.php` | Lista todos (aceita `?nome=&ativo=`) |
| GET | `/api/alunos.php?id=1` | Busca um aluno |
| POST | `/api/alunos.php` | Cria aluno (JSON no body) |
| PUT | `/api/alunos.php?id=1` | Atualiza aluno (JSON no body) |
| DELETE | `/api/alunos.php?id=1` | Remove aluno |

O mesmo padrao se aplica para `instrutores`, `modalidades`, `planos` e `matriculas`.

---

## Funcionalidades

- Autenticacao com sessao PHP
- CRUD completo para 5 entidades (alunos, instrutores, modalidades, planos, matriculas)
- API REST com respostas JSON
- Filtros por nome, status, plano, modalidade
- Modais dinamicos (add/edit sem reload de pagina)
- Calculo automatico de data de vencimento e valor ao criar matricula
- Dashboard com metricas e graficos (Chart.js)
- 3 tipos de relatorio em PDF (FPDF): alunos, matriculas e financeiro
- Design responsivo com identidade visual DumbFit (dark + lime)
