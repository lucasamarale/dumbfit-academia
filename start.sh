#!/bin/bash
# =========================================================
# DumbFit Academia — Script de inicializacao
# Uso: ./start.sh  (ou bash start.sh)
# =========================================================

DIR="$(cd "$(dirname "$0")" && pwd)"
PORT=8080

echo ""
echo "  ============================================="
echo "  DumbFit — Sistema de Gerenciamento"
echo "  Projeto A3 — Sistemas de Desenvolvimento"
echo "  ============================================="
echo ""

# Verifica PHP
if ! command -v php &>/dev/null; then
    echo "  [ERRO] PHP nao encontrado."
    echo ""
    echo "  Instale com:"
    echo "    Homebrew:  brew install php"
    echo "    XAMPP:     https://www.apachefriends.org"
    echo ""
    exit 1
fi

PHP_VERSION=$(php -r "echo PHP_MAJOR_VERSION;")
if [ "$PHP_VERSION" -lt 7 ]; then
    echo "  [AVISO] PHP $PHP_VERSION detectado. Recomenda-se PHP 7.4+"
fi

# Verifica SQLite
HAS_SQLITE=$(php -r "echo extension_loaded('pdo_sqlite') ? 'sim' : 'nao';")
if [ "$HAS_SQLITE" != "sim" ]; then
    echo "  [ERRO] Extensao pdo_sqlite nao encontrada."
    echo "  Verifique sua instalacao do PHP."
    exit 1
fi

# Verifica banco de dados
if [ ! -f "$DIR/config/academia.sqlite" ]; then
    echo "  [AVISO] Banco nao encontrado — criando..."
    php "$DIR/setup.php"
fi

echo "  [OK] PHP $(php -r 'echo PHP_VERSION;') encontrado"
echo "  [OK] SQLite habilitado"
echo "  [OK] Banco de dados pronto"
echo ""
echo "  Iniciando servidor em http://localhost:$PORT"
echo ""
echo "  Login: admin / admin123"
echo ""
echo "  Pressione Ctrl+C para parar"
echo ""

# Abre o browser automaticamente (macOS)
sleep 1 && open "http://localhost:$PORT" &

# Inicia servidor PHP
php -S "localhost:$PORT" -t "$DIR"
