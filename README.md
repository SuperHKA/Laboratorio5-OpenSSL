# Documentación del Laboratorio: Seguridad en PHP con OpenSSL

## Introducción

En este laboratorio se trabajó con la biblioteca OpenSSL en PHP para implementar funciones criptográficas básicas. Se realizaron pruebas relacionadas con generación de llaves, firma digital, verificación y cifrado de información utilizando scripts proporcionados previamente.

## Objetivo

Aplicar funciones criptográficas mediante OpenSSL en PHP para comprender el funcionamiento de procesos de seguridad como cifrado y firma digital.

## Metodología

1. Verificación de la extensión OpenSSL en PHP.
2. Ejecución de los scripts proporcionados.
3. Validación de resultados generados por cada función.
4. Captura de evidencias de ejecución.
5. Documentación técnica de las funciones utilizadas.

---

# Documentación de Funciones

## 1. firma7

Captura de pantalla y funcionamiento![C](Images/image2.png)

### Propósito

Generar una firma digital utilizando una llave privada.

### Parámetros

* Mensaje original.
* Llave privada.
* Algoritmo de cifrado.

### Valor devuelto

Firma digital generada en formato binario o codificado.

### Explicación

La función utiliza criptografía asimétrica para firmar un mensaje y garantizar autenticidad e integridad.

---

## 2. Firmaotra

Captura de pantalla y funcionamiento![C](Images/image3.png)

### Propósito

Realizar una variante de firma digital utilizando OpenSSL.

### Parámetros

* Texto a firmar.
* Llave privada.

### Valor devuelto

Cadena firmada digitalmente.

### Explicación

Se aplica una operación criptográfica de firma usando la clave privada del emisor para validar el origen del mensaje.

---

## 3. FirmaMensaje

Captura de pantalla y funcionamiento![C](Images/image4.png)

### Propósito

Firmar y verificar mensajes digitales.

### Parámetros

* Mensaje.
* Llave privada.
* Llave pública.

### Valor devuelto

Resultado de validación de la firma.

### Explicación

El mensaje es firmado con la llave privada y posteriormente validado con la llave pública correspondiente.

---

## 4. Encriptación.php

Captura de pantalla y funcionamiento![C](Images/image1.png)

### Propósito

Cifrar y descifrar mensajes usando OpenSSL.

### Parámetros

* Texto original.
* Clave secreta.
* Vector de inicialización (IV).

### Valor devuelto

Texto cifrado y texto descifrado.

### Explicación

Se utiliza el algoritmo AES-128-CBC para proteger información mediante cifrado simétrico. El IV agrega seguridad adicional al proceso.

---

# Adicionado/Mejorado en Encriptacion.php

Captura de pantalla y funcionamiento![C](Images/image1.png)

## Descripción

Se desarrolló un formulario web interactivo para cifrar y descifrar mensajes utilizando OpenSSL y AES-128-CBC.

## Funcionalidades

* Captura del mensaje y clave secreta.
* Validación de campos.
* Generación dinámica del IV.
* Cifrado del mensaje.
* Descifrado inmediato para comprobación.
* Visualización del IV, texto cifrado y resultado descifrado.

---

# Dificultades Encontradas

## Problema

Algunos equipos no reconocían correctamente la ruta del archivo `openssl.cnf`.

## Solución

* Cambiar manualmente la ruta del parámetro `config`.
* Utilizar rutas dinámicas compatibles con XAMPP/WampServer.

---

# Conclusión

El laboratorio permitió comprender el uso de OpenSSL en PHP para implementar mecanismos básicos de seguridad informática. También ayudó a reforzar conceptos relacionados con cifrado, firmas digitales y protección de información en aplicaciones web.
