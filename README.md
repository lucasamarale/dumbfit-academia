# DumbFit Academia — Sistema de Gerenciamento

**Projeto A3 — Desenvolvimento de Sistemas**  
Grupo: Lucas Amaral Evangelista (22508120), João Victor de Sousa Pinto (22507078), Lucas Vieira

---

## Tecnologias

| Tecnologia | Versão | Uso |
|---|---|---|
| PHP | 7.4+ | Backend |
| SQLite | 3 | Banco de dados |
| PDO | - | Acesso ao BD |
| FPDF | 1.86 | Geração de PDF |
| Bootstrap Icons | 1.11.3 | Ícones |
| Chart.js | 4.4.0 | Gráficos |
| Plus Jakarta Sans | - | Fonte |

---

## Como rodar

### Opção mais fácil (macOS)
Dê duplo clique no arquivo `INICIAR_DUMBFIT.command`. O sistema abre automaticamente no navegador.

### Via terminal
```bash
bash start.sh
```

### Acesso
```
http://localhost:8080
```
- Usuário: `admin`
- Senha: `admin123`

---

## Instalação manual (se necessário)

### Instalar FPDF (necessário para relatórios PDF)
```bash
php setup.php
```
Ou baixe manualmente em [fpdf.org](http://www.fpdf.org) e coloque `fpdf.php` na pasta `fpdf/`.

> O banco de dados SQLite já vem pré-configurado e populado. Não é necessário instalar MySQL nem rodar scripts SQL.

---

## Estrutura de Arquivos

```
academia_sistema/
├── index.php               # Login
├── logout.php              # Logout
├── dashboard.php           # Dashboard com gráficos
├── alunos.php              # CRUD de Alunos
├── instrutores.php         # CRUD de Instrutores
├── modalidades.php         # CRUD de Modalidades
├── planos.php              # CRUD de Planos
├── matriculas.php          # CRUD de Matrículas
├── setup.php               # Instalador do FPDF
├── start.sh                # Script de inicialização (terminal)
├── INICIAR_DUMBFIT.command # Inicialização por duplo clique (macOS)
├── database.sql            # Schema SQL exportado
├── config/
│   ├── db.php              # Conexão PDO com SQLite
│   └── academia.sqlite     # Banco de dados pré-populado
├── includes/
│   ├── auth.php            # Verificação de sessão
│   ├── header.php          # Layout: head + sidebar
│   └── footer.php          # Layout: fechamento
├── assets/
│   └── style.css           # Design system DumbFit
├── api/
│   ├── alunos.php          # REST: GET/POST/PUT/DELETE
│   ├── instrutores.php     # REST: GET/POST/PUT/DELETE
│   ├── modalidades.php     # REST: GET/POST/PUT/DELETE
│   ├── planos.php          # REST: GET/POST/PUT/DELETE
│   └── matriculas.php      # REST: GET/POST/PUT/DELETE
├── relatorios/
│   ├── index.php           # Página de relatórios
│   ├── pdf_alunos.php      # PDF: lista de alunos (FPDF)
│   ├── pdf_matriculas.php  # PDF: lista de matrículas (FPDF)
│   └── pdf_financeiro.php  # PDF: relatório financeiro (FPDF)
└── fpdf/
    └── fpdf.php            # Biblioteca FPDF (incluída)
```

---

## API REST

Todos os endpoints seguem o padrão REST com respostas JSON.

### Exemplo — Alunos (`/api/alunos.php`)

| Método | URL | Descrição |
|---|---|---|
| GET | `/api/alunos.php` | Lista todos (aceita `?nome=&ativo=`) |
| GET | `/api/alunos.php?id=1` | Busca um aluno |
| POST | `/api/alunos.php` | Cria aluno (JSON no body) |
| PUT | `/api/alunos.php?id=1` | Atualiza aluno (JSON no body) |
| DELETE | `/api/alunos.php?id=1` | Remove aluno |

O mesmo padrão se aplica para `instrutores`, `modalidades`, `planos` e `matriculas`.

---

## Funcionalidades

- Autenticação com sessão PHP
- CRUD completo para 5 entidades (alunos, instrutores, modalidades, planos, matrículas)
- API REST com respostas JSON
- Filtros por nome, status, plano, modalidade
- Modais dinâmicos (add/edit sem reload de página)
- Cálculo automático de data de vencimento ao criar matrícula
- Dashboard com métricas e gráficos (Chart.js)
- 3 tipos de relatório em PDF (FPDF): alunos, matrículas e financeiro
- Design responsivo com identidade visual DumbFit (dark + lime #C8FF00)
