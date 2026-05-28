<?PHP

$configPath = 'C:\\wamp64\\bin\\php\\php8.3.28\\extras\\ssl\\openssl.cnf';
$config = array(
    'config' => $configPath,
    'private_key_bits' => 2048,
    'private_key_type' => OPENSSL_KEYTYPE_RSA,
);

$privateKey = openssl_pkey_new($config);
if ($privateKey === false) {
    die('Error al generar la llave privada: ' . openssl_error_string());
}

// Guardar la llave privada en private.key. No compartir este archivo con nadie.
if (!openssl_pkey_export_to_file($privateKey, 'private.key', null, $config)) {
    die('Error al exportar la llave privada: ' . openssl_error_string());
}

// Generar la llave pública para la llave privada.
$a_key = openssl_pkey_get_details($privateKey);
if ($a_key === false || !isset($a_key['key'])) {
    die('Error al obtener detalles de la llave pública: ' . openssl_error_string());
}

// Guardar la llave pública en public.key.
file_put_contents('public.key', $a_key['key']);

?>