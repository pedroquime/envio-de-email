<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'C:/xampp/htdocs/SiteBMCHOVA10/vendor/autoload.php';

/**
 * Função para enviar e-mail de fatura (estilo profissional)
 */
function enviarFaturaPorEmail($dadosPedido, $itensPedido) {
    $mail = new PHPMailer(true);

    try {
        // Configuração SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'pedroquime4@gmail.com';
        $mail->Password = "cpfq dvub pukq yotn";
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';

        // Remetente e destinatário
        $mail->setFrom('faturas@bmchova.com', 'BMchova Tecnologia - Faturação');
        $mail->addAddress($dadosPedido['email_cliente'], $dadosPedido['nome_cliente']);
        $mail->addBCC('faturas@bmchova.com'); // Cópia para arquivo
        $mail->addReplyTo('financeiro@bmchova.com', 'Departamento Financeiro');

        // Conteúdo
        $mail->isHTML(true);
        $mail->Subject = 'Fatura #' . $dadosPedido['id_pedido'] . ' - BMchova Tecnologia';

        // Anexar PDF (opcional)
        // $mail->addAttachment('caminho/para/fatura.pdf', 'Fatura.pdf');

        // Corpo HTML (template de fatura)
        $mail->Body = construirTemplateFatura($dadosPedido, $itensPedido);
        $mail->AltBody = gerarTextoPlanoFatura($dadosPedido, $itensPedido);

        return $mail->send();

    } catch (Exception $e) {
        error_log("Erro ao enviar fatura: " . $e->getMessage());
        return $e->getMessage();
    }
}

/**
 * Template HTML para fatura profissional
 */
function construirTemplateFatura($dadosPedido, $itensPedido) {
    $dataEmissao = date('d/m/Y');
    $dataVencimento = date('d/m/Y', strtotime('+3 days'));
    $totalGeral = 0;

    $html = <<<HTML
<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fatura #{$dadosPedido['id_pedido']} - BMchova</title>
    <style>
        body { font-family: 'Arial', sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f5f5f5; }
        .container { max-width: 800px; margin: 20px auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { background: #0056b3; padding: 20px; color: white; display: flex; justify-content: space-between; }
        .logo { font-size: 24px; font-weight: bold; }
        .fatura-info { text-align: right; }
        .content { padding: 30px; }
        .footer { background: #f1f1f1; padding: 15px; text-align: center; font-size: 12px; color: #666; }
        .info-cliente, .info-empresa { margin-bottom: 30px; }
        h1 { margin: 0; font-size: 24px; }
        h2 { color: #0056b3; font-size: 20px; margin-top: 0; border-bottom: 2px solid #0056b3; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f2f2f2; }
        .text-right { text-align: right; }
        .total { font-weight: bold; font-size: 18px; background: #f9f9f9; }
        .assinatura { margin-top: 50px; border-top: 1px dashed #333; width: 300px; text-align: center; padding-top: 10px; }
        .notas { margin-top: 30px; font-size: 14px; color: #666; }
        @media print {
            body { background: none; }
            .container { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">BMCHOVA TECNOLOGIA, LDA</div>
            <div class="fatura-info">
                <h1>FATURA #{$dadosPedido['id_pedido']}</h1>
                <p>Data: {$dataEmissao}</p>
                <p>Vencimento: {$dataVencimento}</p>
            </div>
        </div>
        
        <div class="content">
            <div style="display: flex; justify-content: space-between; margin-bottom: 30px;">
                <div class="info-empresa">
                    <h2>Emitente</h2>
                    <p><strong>BMchova Tecnologia, LDA</strong></p>
                    <p>NIF: 541234567LA045</p>
                    <p>Av. 21 de Janeiro, Morro Bento</p>
                    <p>Luanda, Angola</p>
                    <p>Tel: +244 937 493 958</p>
                    <p>Email: faturas@bmchova.com</p>
                </div>
                
                <div class="info-cliente">
                    <h2>Cliente</h2>
                    <p><strong>{$dadosPedido['nome_cliente']}</strong></p>
                    <p>Endereço: {$dadosPedido['endereco_entrega']}</p>
                    <p>Email: {$dadosPedido['email_cliente']}</p>
                    <p>Tel: {$dadosPedido['telefone_cliente']}</p>
                </div>
            </div>
            
            <h2>Detalhes da Fatura</h2>
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Descrição</th>
                        <th>Qtd</th>
                        <th class="text-right">Preço Unitário</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
HTML;

    foreach ($itensPedido as $index => $item) {
        $totalItem = $item['qtd'] * $item['preco'];
        $totalGeral += $totalItem;
        $html .= "<tr>
                    <td>" . ($index + 1) . "</td>
                    <td>{$item['produto']}</td>
                    <td>{$item['qtd']}</td>
                    <td class='text-right'>" . number_format($item['preco'], 2, ',', '.') . " Kz</td>
                    <td class='text-right'>" . number_format($totalItem, 2, ',', '.') . " Kz</td>
                </tr>";
    }

    $html .= <<<HTML
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right total">Subtotal</td>
                        <td class="text-right total">{$dadosPedido['total']} Kz</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-right total">IVA (14%)</td>
                        <td class="text-right total">0,00 Kz</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-right total">Total a Pagar</td>
                        <td class="text-right total">{$dadosPedido['total']} Kz</td>
                    </tr>
                </tfoot>
            </table>
            
            <div class="notas">
                <p><strong>Método de Pagamento:</strong> {$dadosPedido['metodo_pagamento']}</p>
                <p><strong>Dados Bancários:</strong></p>
                <p>Banco: BAI | Conta: 16306516410001 | IBAN: AO06.0040.0000.6306.5164.1015.1</p>
            </div>
            
            <div class="assinatura">
                <p>_________________________________</p>
                <p>Assinatura Autorizada</p>
                <p>BMchova Tecnologia, LDA</p>
            </div>
            
            <div class="notas">
                <p><strong>Notas:</strong></p>
                <p>1. Esta fatura é válida para efeitos fiscais</p>
                <p>2. Prazo de pagamento: 3 dias úteis</p>
                <p>3. Em caso de dúvidas, contacte: financeiro@bmchova.com</p>
            </div>
        </div>
        
        <div class="footer">
            <p>BMchova Tecnologia, LDA - NIF: 541234567LA045</p>
            <p>Av. 21 de Janeiro, Morro Bento - Luanda, Angola | Tel: +244 937 493 958</p>
        </div>
    </div>
</body>
</html>
HTML;

    return $html;
}

/**
 * Versão em texto puro da fatura
 */
function gerarTextoPlanoFatura($dadosPedido, $itensPedido) {
    $dataEmissao = date('d/m/Y');
    $texto = "BMCHOVA TECNOLOGIA, LDA\n";
    $texto .= "NIF: 541234567LA045\n";
    $texto .= "Av. 21 de Janeiro, Morro Bento - Luanda\n";
    $texto .= "Tel: +244 937 493 958 | Email: faturas@bmchova.com\n\n";
    
    $texto .= "FATURA #{$dadosPedido['id_pedido']}\n";
    $texto .= "Data: {$dataEmissao} | Vencimento: " . date('d/m/Y', strtotime('+3 days')) . "\n\n";
    
    $texto .= "Cliente: {$dadosPedido['nome_cliente']}\n";
    $texto .= "Endereço: {$dadosPedido['endereco_entrega']}\n";
    $texto .= "Email: {$dadosPedido['email_cliente']}\n";
    $texto .= "Tel: {$dadosPedido['telefone_cliente']}\n\n";
    
    $texto .= "ITENS DA FATURA:\n";
    $texto .= str_pad("Item", 6) . str_pad("Descrição", 30) . str_pad("Qtd", 6) . str_pad("Preço", 15) . str_pad("Total", 15) . "\n";
    $texto .= str_repeat("-", 72) . "\n";
    
    $totalGeral = 0;
    foreach ($itensPedido as $index => $item) {
        $totalItem = $item['qtd'] * $item['preco'];
        $totalGeral += $totalItem;
        $texto .= str_pad($index + 1, 6) . 
                 str_pad(substr($item['produto'], 0, 28), 30) . 
                 str_pad($item['qtd'], 6) .
                 str_pad(number_format($item['preco'], 2, ',', '.') . " Kz", 15) .
                 str_pad(number_format($totalItem, 2, ',', '.') . " Kz", 15) . "\n";
    }
    
    $texto .= "\n";
    $texto .= str_pad("Subtotal:", 42) . str_pad($dadosPedido['total'] . " Kz", 30, " ", STR_PAD_LEFT) . "\n";
    $texto .= str_pad("IVA (14%):", 42) . str_pad("0,00 Kz", 30, " ", STR_PAD_LEFT) . "\n";
    $texto .= str_pad("TOTAL A PAGAR:", 42) . str_pad($dadosPedido['total'] . " Kz", 30, " ", STR_PAD_LEFT) . "\n\n";
    
    $texto .= "DADOS BANCÁRIOS:\n";
    $texto .= "Banco: BAI | Conta: 16306516410001 | IBAN: AO06.0040.0000.6306.5164.1015.1\n";
    $texto .= "Método de Pagamento: {$dadosPedido['metodo_pagamento']}\n\n";
    
    $texto .= "NOTAS:\n";
    $texto .= "1. Prazo de pagamento: 3 dias úteis\n";
    $texto .= "2. Enviar comprovativo para financeiro@bmchova.com\n";
    $texto .= "3. Esta fatura é válida para efeitos fiscais\n\n";
    
    $texto .= "BMchova Tecnologia, LDA\n";
    $texto .= "Assinatura Autorizada\n";
    
    return $texto;
}
?>