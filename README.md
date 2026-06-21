# Banco Cripto Biometrico

Proyecto combinado entre:

- `pabloap1/banco_biometrico`: banco PHP/MySQL con registro, login, saldo y transferencias.
- `mejiaisaac8899-byte/api-criptos-isaac1`: API Python/FastAPI con ESPCAM, procesamiento de palma y modelo ONNX.

## Pantallas

- `index.php`: pagina de inicio explicando el proyecto.
- `login.php` y `register.php`: acceso y alta de clientes.
- `dashboard.php`: panel con Cliente, Pagos, Seguridad, Configuracion y Soporte, inspirado en la imagen de referencia.
- `transfer.php`: transferencias entre cuentas.
- `pos.php`: pago con palma para flujo de seguridad.
- `comercios.php`: unica pestana donde se usa ESPCAM/API cripto para registrar, afiliar cuentas y verificar clientes.

## Instalacion en XAMPP

1. Copia esta carpeta a `C:\xampp\htdocs\banco_cripto_biometrico`.
2. Inicia Apache y MySQL desde `C:\xampp\xampp-control.exe`.
3. Importa `database.sql` en phpMyAdmin o ejecutalo en MySQL.
4. Abre `http://localhost/banco_cripto_biometrico`.

Usuarios demo:

- Usuario: `cliente`
- Usuario: `comercio`
- Contrasena para ambos: `demo123`

## API biometrica

Desde la carpeta `api_criptos`:

```bash
python -m pip install -r requirements.txt
python -m uvicorn main:app --host 0.0.0.0 --port 8000
```

La web detecta el host desde donde la abras y usa el puerto `8000` para el API. En local sera `http://127.0.0.1:8000`; si abres la web con la IP de la PC, usara esa misma IP. Para el ESPCAM usa la IP de esta PC en tu red, por ejemplo:

```text
http://192.168.1.50:8000/upload
```

Cuando el ESPCAM sube una imagen a `/upload`, la pestana `Comercios` la detecta automaticamente, muestra la vista previa y habilita los botones de registrar o verificar.

Endpoints agregados para PHP:

- `GET /api/health`
- `GET /api/latest-image`
- `POST /api/register` con `cedula` e `image_base64`
- `POST /api/verify` con `cedula` e `image_base64`

El ESPCAM conserva el endpoint original:

- `POST /upload`

Si el API corre en otra URL, configura la variable `BIOMETRIC_API_URL`.
