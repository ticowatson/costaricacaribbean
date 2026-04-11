
<?php
// procesar_unete.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$recaptcha = $_POST['g-recaptcha-response'] ?? '';
if ($recaptcha === '') {
  die("Captcha missing. Please verify and try again.");
}

$secret = '6LdkTZErAAAAADn4r8l51QL9wZDz-QQILmdqXEPv'; // <-- THIS is what you were missing

$verifyUrl = "https://www.google.com/recaptcha/api/siteverify";
$postData = http_build_query([
  'secret'   => $secret,
  'response' => $recaptcha,
  'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
]);

$ch = curl_init($verifyUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$res = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($res === false) {
  die("Captcha verify request failed: " . $err);
}

$data = json_decode($res, true);
if (empty($data['success'])) {
  $codes = isset($data['error-codes']) ? implode(", ", $data['error-codes']) : "unknown";
  die("Captcha verification failed: " . $codes);
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Si alguien entra directo, lo mandamos al formulario
    header('Location: unete.php');
    exit;
}

// Helper para limpiar texto
function clean_input($key, $default = '')
{
    if (!isset($_POST[$key])) return $default;
    $value = trim($_POST[$key]);
    // Evita tags raros
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Recoger campos
$business_name  = clean_input('business_name');
$contact_name   = clean_input('contact_name');
$whatsapp       = clean_input('whatsapp');
$email          = clean_input('email');
$beach          = clean_input('beach');
$business_type  = clean_input('business_type');
$plan           = clean_input('plan');
$message        = clean_input('message');
$free_month     = isset($_POST['free_month']) ? 'Sí, desea el primer mes gratis' : 'No, no marcó primer mes gratis';

// Validación básica (mínimo decente)
$errors = [];

if ($business_name === '')  $errors[] = 'El nombre del negocio es obligatorio.';
if ($contact_name === '')   $errors[] = 'El nombre de contacto es obligatorio.';
if ($whatsapp === '')       $errors[] = 'El WhatsApp de contacto es obligatorio.';
if ($plan === '')           $errors[] = 'No se recibió el plan seleccionado.';

// Si hay errores, mostramos algo sencillo (luego lo puedes estilizar con Bootstrap)
if (!empty($errors)) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Error en el formulario</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet"
              href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
    </head>
    <body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="alert alert-danger">
                    <h4 class="alert-heading">Hay algunos problemas con tu solicitud:</h4>
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo $err; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <hr>
                    <p class="mb-0">
                        <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm">
                            Volver y corregir
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    </body>
    </html>
    <?php
    exit;
}

// Construir correo para ti (admin)
$to_main      = 'hola@costaricacaribbean.com';
$to_partners  = 'partners@costaricacaribbean.com'; // crea este alias en tu hosting
$to           = $to_main . ', ' . $to_partners;

$subject = 'Nueva solicitud de socio - ' . $business_name;

// Cuerpo en texto plano (simple y claro)
$body  = "Nueva solicitud desde CostaRicaCaribbean.com - Página Únete\n\n";
$body .= "---------------------------------------\n";
$body .= "DATOS DEL NEGOCIO\n";
$body .= "---------------------------------------\n";
$body .= "Nombre del negocio:  {$business_name}\n";
$body .= "Nombre de contacto:  {$contact_name}\n";
$body .= "WhatsApp:            {$whatsapp}\n";
$body .= "Correo electrónico:  " . ($email ?: 'No proporcionado') . "\n";
$body .= "Playa:               " . ($beach ?: 'No indicado') . "\n";
$body .= "Tipo de negocio:     " . ($business_type ?: 'No indicado') . "\n";
$body .= "Plan seleccionado:   {$plan}\n";
$body .= "Primer mes gratis:   {$free_month}\n\n";

$body .= "---------------------------------------\n";
$body .= "MENSAJE / DETALLES\n";
$body .= "---------------------------------------\n";
$body .= ($message ?: 'Sin mensaje adicional') . "\n\n";

$body .= "---------------------------------------\n";
$body .= "Meta info\n";
$body .= "---------------------------------------\n";
$body .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'N/A') . "\n";
$body .= "Fecha/hora: " . date('Y-m-d H:i:s') . "\n";
$body .= "URL origen: " . ($_SERVER['HTTP_REFERER'] ?? 'N/A') . "\n";

// Headers
$from_email = 'no-reply@costaricacaribbean.com'; // configúralo en tu hosting
if (!filter_var($from_email, FILTER_VALIDATE_EMAIL)) {
    $from_email = 'no-reply@example.com';
}

$headers  = "From: Costa Rica Caribbean <{$from_email}>\r\n";
$headers .= "Reply-To: " . ($email ?: 'hola@costaricacaribbean.com') . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Enviar el correo a ti
$mailSent = @mail($to, $subject, $body, $headers);

// (Opcional) Enviar correo de confirmación al cliente si dejó email
if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $subject_client = 'Hemos recibido tu solicitud - CostaRicaCaribbean.com';

    $body_client  = "Hola {$contact_name},\n\n";
    $body_client .= "Gracias por tu interés en unirte a CostaRicaCaribbean.com.\n";
    $body_client .= "Hemos recibido la información de tu negocio y te contactaremos pronto.\n\n";
    $body_client .= "Resumen de tu solicitud:\n";
    $body_client .= " - Negocio: {$business_name}\n";
    $body_client .= " - Plan: {$plan}\n";
    $body_client .= " - Playa: " . ($beach ?: 'No indicado') . "\n";
    $body_client .= " - Tipo de negocio: " . ($business_type ?: 'No indicado') . "\n\n";
    $body_client .= "Si necesitas modificar algo, puedes escribirnos a:\n";
    $body_client .= "hola@costaricacaribbean.com o por WhatsApp +506 8890 2444\n\n";
    $body_client .= "Pura vida,\n";
    $body_client .= "Equipo CostaRicaCaribbean.com\n";

    $client_headers  = "From: Costa Rica Caribbean <{$from_email}>\r\n";
    $client_headers .= "MIME-Version: 1.0\r\n";
    $client_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    @mail($email, $subject_client, $body_client, $client_headers);
}

// Respuesta simple en pantalla
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Solicitud enviada | CostaRicaCaribbean.com</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4 text-center">
            <?php if ($mailSent): ?>
              <h1 class="h4 mb-3">¡Gracias por tu interés! 🎉</h1>
              <p class="mb-3">
                Hemos recibido tu solicitud para unirte a <strong>CostaRicaCaribbean.com</strong>.
              </p>
              <p class="mb-3">
                Muy pronto alguien de nuestro equipo te contactará por WhatsApp o correo para
                revisar los detalles de tu negocio y los siguientes pasos.
              </p>
            <?php else: ?>
              <h1 class="h4 mb-3 text-danger">Hubo un problema al enviar tu solicitud</h1>
              <p class="mb-3">
                Intenta de nuevo en unos minutos o escríbenos directamente a
                <a href="mailto:hola@costaricacaribbean.com">hola@costaricacaribbean.com</a>.
              </p>
            <?php endif; ?>

            <a href="unete.php" class="btn btn-primary mt-3">Volver a la página Únete</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
