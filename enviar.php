<?php
// enviar.php
$nome =($_POST['nome']);
$sobrenome =($_POST['sobre_nome']);
$email = ($_POST['email']);
$mensagem = ($_POST['mensagem']);


require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


$mail = new PHPMailer (true); // Cria uma nova instância do PHPMailer
$mail->CharSet = 'UTF-8'; // Define o charset para UTF-8
$mail->isSMTP();

$mail->Host = 'smtp.gmail.com'; // Servidor SMTP
$mail->Port = 587; // Porta SMTP
$mail->SMTPSecure = 'tls'; // Segurança TLS
$mail->SMTPAuth = true;
$mail-> Username ="pedroquime4@gmail.com"; // Seu email
$mail->Password = "cpfq dvub pukq yotn"; // Sua senha
// $mail->Username = 'marketingbmchova@gmail.com';
// $mail->Password = "xkhb wlqi oaqu jrbo";

// configuração da mensagem

$mail->setFrom ($mail->Username, 'pedro'); // De quem é o email
$mail->addAddress('pedroquime@gmail.com'); // Para quem é o email
$mail->Subject = 'Confirmação de pagamento'; // Assunto do email

$conte =" 

você recebeu uma mensagem de $nome $sobrenome ($email):
 <br><br>
 Mensagem: $mensagem <br><br>

 
 <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333;'>
            <div style='background-color: #0066cc; padding: 20px; color: white;'>
                <h1 style='margin: 0;'>BMchova - Tecnologia</h1>
            </div>
            
            <div style='padding: 20px;'
                <p>Seu pedido foi recebido e está sendo processado.</p>
                
                <div style='margin-top: 20px; padding: 15px; background-color: #f5f5f5; border-radius: 5px;'>
                    <h4 style='margin-top: 0;'>Informações importantes:</h4>
                    <ul style='padding-left: 20px;'>
                        <li>Você receberá uma confirmação quando o pagamento for aprovado</li>
                        <li>O prazo de entrega é de 3 a 5 dias úteis</li>
                        <li>Qualquer dúvida, responda este e-mail</li>
                    </ul>
                </div>
            </div>
            
            <div style='background-color: #f5f5f5; padding: 15px; text-align: center; font-size: 12px; color: #666;'>
                <p>Este é um e-mail automático, por favor não responda diretamente.</p>
                <p>© " . date('Y') . " BMchova - Tecnologia. Todos os direitos reservados.</p>
            </div>
        </div>";
 
 
 
 
 ;

$mail->IsHTML(true); // Define que o email será em HTML
$mail->Body = $conte; // Corpo do email
if (!$mail->send()) {
    echo 'Erro ao enviar mensagem: ' . $mail->ErrorInfo;
} else {
    echo 'Mensagem enviada com sucesso!';
}

?>