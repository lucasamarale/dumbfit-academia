<?php
/**
 * setup.php — Instalação automatica do FPDF
 * Execute uma vez via terminal: php setup.php
 * Ou acesse via browser: http://localhost/setup.php
 */

echo "=== DumbFit Academia - Setup ===\n\n";

$fpdf_dir  = __DIR__ . '/fpdf';
$fpdf_file = $fpdf_dir . '/fpdf.php';

if (file_exists($fpdf_file)) {
    echo "[OK] FPDF ja esta instalado em fpdf/fpdf.php\n";
} else {
    echo "[...] Baixando FPDF 1.86...\n";
    if (!is_dir($fpdf_dir)) mkdir($fpdf_dir, 0755, true);

    // Tenta baixar via file_get_contents
    $url = 'https://raw.githubusercontent.com/Setasign/FPDF/master/fpdf.php';
    $content = @file_get_contents($url);

    if ($content !== false) {
        file_put_contents($fpdf_file, $content);
        echo "[OK] FPDF instalado com sucesso!\n";
    } else {
        // Tenta via curl
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            $content = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($content && $code === 200) {
                file_put_contents($fpdf_file, $content);
                echo "[OK] FPDF instalado via cURL!\n";
            } else {
                echo "[ERRO] Não foi possivel baixar o FPDF automaticamente.\n";
                echo "Baixe manualmente em http://www.fpdf.org e coloque fpdf.php em fpdf/\n";
            }
        } else {
            echo "[ERRO] cURL nao disponivel.\n";
            echo "Baixe manualmente em http://www.fpdf.org e coloque fpdf.php em fpdf/\n";
        }
    }
}

echo "\n[INFO] Acesso ao sistema: http://localhost/index.php\n";
echo "[INFO] Usuario: admin | Senha: admin123\n";
echo "\nSetup concluido!\n";
