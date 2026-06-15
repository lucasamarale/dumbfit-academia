#!/bin/bash
# =================================================
# DumbFit Academia — Clique duplo para iniciar!
# =================================================

DIR="$(cd "$(dirname "$0")" && pwd)"
PORT=8080

clear
echo ""
echo "  dumbFIT Academia - Sistema em execucao"
echo "  ======================================="
echo ""

# Verifica PHP
if ! command -v php &>/dev/null; then
    echo "  [ERRO] PHP nao encontrado no seu Mac."
    echo ""
    echo "  Para instalar, abra o Terminal e execute:"
    echo "    brew install php"
    echo ""
    echo "  Nao tem Homebrew? Instale em: https://brew.sh"
    echo ""
    read -p "  Pressione Enter para fechar..."
    exit 1
fi

# Verifica pdo_sqlite
HAS_SQLITE=$(php -r "echo extension_loaded('pdo_sqlite') ? 'ok' : 'nao';")
if [ "$HAS_SQLITE" != "ok" ]; then
    echo "  [ERRO] Extensao pdo_sqlite nao habilitada."
    echo "  Tente: brew install php"
    read -p "  Pressione Enter para fechar..."
    exit 1
fi

echo "  PHP $(php -r 'echo PHP_VERSION;') OK"
echo "  SQLite OK"
echo "  Banco de dados: $DIR/config/academia.sqlite"
echo ""
echo "  Servidor iniciado em: http://localhost:$PORT"
echo "  Login: admin / Senha: admin123"
echo ""
echo "  Abrindo navegador..."
echo "  (Pressione Ctrl+C para parar o servidor)"
echo ""

# Abre browser depois de 1 segundo
(sleep 1 && open "http://localhost:$PORT/index.php") &

# Inicia PHP built-in server
php -S "localhost:$PORT" -t "$DIR" 2>&1
