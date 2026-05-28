<?php
/* Interfaz y flujo seguro para cifrado con AES-128-CBC
	 - Form con textarea `message` y input `key`
	 - Normaliza la clave a 16 bytes (rellena o trunca)
	 - Genera IV dinámico con openssl_random_pseudo_bytes()
	 - Cifra con openssl_encrypt() y descifra inmediatamente
*/

function normalize_key_16(string $k): string {
		if (strlen($k) > 16) return substr($k, 0, 16);
		return str_pad($k, 16, "\0");
}

$errors = [];
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$message = isset($_POST['message']) ? trim($_POST['message']) : '';
		$userKey = isset($_POST['key']) ? $_POST['key'] : '';

		if ($message === '') $errors[] = 'El campo Mensaje no puede estar vacío.';
		if ($userKey === '') $errors[] = 'El campo Clave Secreta no puede estar vacío.';

		if (empty($errors)) {
				$key16 = normalize_key_16($userKey);

				$cipher = 'AES-128-CBC';
				$ivlen = openssl_cipher_iv_length($cipher);
				$iv = openssl_random_pseudo_bytes($ivlen);

				// cifrar (usar OPENSSL_RAW_DATA y luego base64_encode para claridad)
				$raw = openssl_encrypt($message, $cipher, $key16, OPENSSL_RAW_DATA, $iv);
				if ($raw === false) {
						$errors[] = 'Error durante el cifrado: ' . openssl_error_string();
				} else {
						$cipher_b64 = base64_encode($raw);
						// descifrar inmediatamente para verificación
						$decrypted = openssl_decrypt(base64_decode($cipher_b64), $cipher, $key16, OPENSSL_RAW_DATA, $iv);

						$result = [
								'iv_hex' => bin2hex($iv),
								'cipher_b64' => $cipher_b64,
								'decrypted' => $decrypted,
						];
				}
		}
}

?>

<!doctype html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Encriptación AES-128-CBC</title>
	<style>
		body{font-family: Arial, Helvetica, sans-serif;max-width:800px;margin:20px}
		label{display:block;margin-top:12px}
		textarea{width:100%;height:120px}
		input[type=text]{width:100%;padding:8px}
		.box{border:1px solid #ddd;padding:12px;margin-top:12px;background:#f9f9f9}
		.error{color:#900}
	</style>
</head>
<body>
	<h2>Encriptación AES-128-CBC</h2>
	<form method="post" novalidate>
		<label>Mensaje en Claro (obligatorio)
			<textarea name="message" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
		</label>

		<label>Clave Secreta Compartida (obligatorio)
			<input type="text" name="key" maxlength="64" value="<?php echo isset($_POST['key']) ? htmlspecialchars($_POST['key']) : ''; ?>">
		</label>

		<button type="submit">Cifrar y Verificar</button>
	</form>

	<?php if (!empty($errors)): ?>
		<div class="box error">
			<strong>Errores:</strong>
			<ul>
				<?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php if ($result): ?>
		<div class="box">
			<strong>Vector de Inicialización (IV) — hex:</strong>
			<pre><?php echo htmlspecialchars($result['iv_hex']); ?></pre>
		</div>

		<div class="box">
			<strong>Texto Cifrado (Base64):</strong>
			<pre><?php echo htmlspecialchars($result['cipher_b64']); ?></pre>
		</div>

		<div class="box">
			<strong>Resultado del Descifrado:</strong>
			<pre><?php echo htmlspecialchars($result['decrypted']); ?></pre>
		</div>
	<?php endif; ?>

</body>
</html>

