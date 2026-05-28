<?PHP

$config = array(
	'config' => 'C:\\wamp64\\bin\\php\\php8.3.28\\extras\\ssl\\openssl.cnf',
	'private_key_bits' => 2048,
	'private_key_type' => OPENSSL_KEYTYPE_RSA,
);

$pkey = openssl_pkey_new($config);
if ($pkey === false) {
	die('Error al crear clave: ' . openssl_error_string());
}

$dn = array(
	'countryName' => 'PA',
	'organizationName' => 'Laboratorio',
	'commonName' => 'Ejemplo Firma',
);

$csr = openssl_csr_new($dn, $pkey, $config);
if ($csr === false) {
	die('Error al crear CSR: ' . openssl_error_string());
}

echo 'CSR creado correctamente';

?>