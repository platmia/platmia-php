# Platmia para PHP

El SDK oficial de la [API de Platmia](https://platmia.com/docs). Cobra en terminales de pago (POS) de Mercado Pago, Getnet y Bci Pagos con una sola integración: creas un pago, el terminal le cobra a tu cliente y recibes el resultado.

## Instalación

```bash
composer require platmia/platmia-php
```

Funciona con PHP 8.1 o superior y sólo necesita las extensiones `curl` y `json`.

## Tu primer pago

Copia tu API Key desde el [panel de Platmia](https://admin.platmia.com/), en **Desarrolladores → API Keys**, y úsala sólo desde tu servidor.

```php
require 'vendor/autoload.php';

$platmia = new \Platmia\Client((string) getenv('PLATMIA_API_KEY'));

// Un terminal simulado: se comporta como uno real, responde solo y no mueve dinero
$terminal = $platmia->terminals->create(['type' => 'simulated', 'description' => 'Terminal de pruebas']);

$payment = $platmia->payments->createAndWait(
    ['terminal_id' => $terminal['id'], 'amount' => 15990, 'description' => 'Pedido 1042'],
    idempotencyKey: 'pedido-1042',
);

if ($payment['status'] === 'payment_authorized') {
    // El cliente pagó: entrega el pedido
}
```

`createAndWait` envía el pago al terminal y espera a que el cliente pague. Responde el pago cuando ya tiene un resultado:

| `status` | Qué pasó |
| --- | --- |
| `payment_authorized` | El cliente pagó. Es el único estado que confirma el pago. |
| `payment_rejected` | El pago no se concretó: la tarjeta fue rechazada, se canceló en el terminal o el terminal dejó de responder. |
| `canceled` | Cancelaste el pago desde la API. |
| `started` | El terminal no pudo recibir el pago: está apagado, sin conexión u ocupado. Revísalo y crea un pago nuevo. |

Con el terminal simulado, el monto decide el resultado: `4001` es un pago rechazado, `4002` un terminal que nunca responde y cualquier otro un pago aprobado. Más en [Pruebas](https://platmia.com/docs/pruebas).

Cada objeto es un arreglo con los mismos campos que responde la API, descritos en la [referencia](https://platmia.com/docs/api/pagos).

### Cuánto esperar

`createAndWait` espera hasta 5 minutos. Si el resultado no llega, lanza `WaitTimeoutException` con el pago, que sigue vivo en el terminal: cancélalo o sigue esperando.

```php
use Platmia\Exception\WaitTimeoutException;

try {
    $platmia->payments->createAndWait(
        ['terminal_id' => $terminal['id'], 'amount' => 15990],
        idempotencyKey: 'pedido-1042',
        waitTimeout: 90,
    );
} catch (WaitTimeoutException $error) {
    $platmia->payments->cancel($error->payment['id']);
    // o: $platmia->payments->waitForResult($error->payment['id']);
}
```

La espera ocupa la solicitud de tu servidor mientras el cliente paga. Si tu servidor web corta las solicitudes largas, elige un `waitTimeout` menor que ese límite, o crea el pago con `payments->create` y entérate del resultado por [webhook](#webhooks).

## Idempotencia

Al crear un pago o un reembolso, pasa tu propia clave en `idempotencyKey`, por ejemplo el número de tu pedido. Si repites la solicitud con la misma clave recibes lo ya creado: nunca se cobra ni se devuelve dos veces.

```php
$platmia->refunds->create(
    ['payment_id' => $payment['id'], 'amount' => 5000, 'reason' => 'Cambio de talla'],
    idempotencyKey: 'devolucion-1042-1',
);
```

La clave lleva letras sin acento, números y signos. Cuando no pasas una, el SDK genera la suya para que sus propios reintentos sean seguros.

## Webhooks

Platmia avisa a la `notification_url` de un pago cada vez que el pago o uno de sus reembolsos cambia de estado. `constructEvent` comprueba que la solicitud viene de Platmia y responde el evento. Necesita el cuerpo tal como llegó, sin interpretar, y el secreto de firma de tu cuenta: **Desarrolladores → Webhooks**, en el panel.

```php
use Platmia\Exception\SignatureVerificationException;
use Platmia\Webhooks;

try {
    $event = Webhooks::constructEvent(
        file_get_contents('php://input'),
        $_SERVER['HTTP_X_PLATMIA_SIGNATURE'] ?? null,
        (string) getenv('PLATMIA_WEBHOOK_SECRET'),
    );
} catch (SignatureVerificationException) {
    http_response_code(400);
    exit;
}

// $event['event'] es `payment.` o `refund.` y el estado; $event['data'] es el pago o el reembolso
if ($event['event'] === 'payment.payment_authorized') {
    // Guarda el evento y procésalo después de responder
}
http_response_code(200);
```

## Listas

`list` responde una página; `iterate` recorre todos los objetos, del más nuevo al más antiguo, y pide cada página cuando la necesita.

```php
$page = $platmia->payments->list(['limit' => 50]);
echo count($page['data']), $page['has_more'] ? ' y más' : '';

foreach ($platmia->refunds->iterate(['payment_id' => $payment['id']]) as $refund) {
    echo $refund['id'], ' ', $refund['status'], PHP_EOL;
}
```

Con `expand` recibes completo un objeto relacionado, y con `exclude` dejas fuera los campos que no usas:

```php
$withTerminal = $platmia->payments->get($payment['id'], ['expand' => ['terminal']]);
echo $withTerminal['terminal']['description'];
```

## Conciliación

Con [Conciliación](https://platmia.com/docs/conciliacion) activa en tu cuenta, `movements` responde cada movimiento de dinero con lo que tu proveedor informa de él (su comisión, su neto, cuándo se libera), y `feeRates` guarda las tarifas que acordaste, contra las que se compara la comisión de cada cobro.

```php
// Lo que diciembre dejó, y cuánto de eso falta por liberar
$summary = $platmia->movements->summary(['from' => '2026-12-01', 'to' => '2026-12-31']);
echo $summary['data'][0]['net_amount'], ' ', $summary['data'][0]['pending_release_amount'], PHP_EOL;

// Los días cuyo saldo en el proveedor no cuadra
$close = $platmia->movements->dailyClose(['from' => '2026-12-01', 'to' => '2026-12-31']);
foreach ($close['data'] as $day) {
    if ($day['balance_differs']) {
        echo $day['date'], PHP_EOL;
    }
}

// Lo que abonó a tu banco, día por día, un proveedor que abona directo
foreach ($close['data'] as $day) {
    if ($day['direct_deposit']) {
        echo $day['date'], ' ', $day['net_amount'], PHP_EOL;
    }
}

// Los cobros que tu proveedor liberó un día, sin importar cuándo se cobraron
$released = $platmia->movements->list(['type' => 'charge', 'released_on' => '2026-12-31']);
echo count($released['data']), $released['has_more'] ? ' y más' : '', PHP_EOL;

// Los cobros que no pagaron la comisión de tus tarifas
foreach ($platmia->movements->iterate(['type' => 'charge', 'fee_check' => 'differs']) as $movement) {
    echo $movement['id'], ' ', $movement['fee_amount'], ' ', $movement['fee_expected_amount'], PHP_EOL;
}

// Una tarifa para una marca de tarjeta en uno de tus códigos de comercio: un porcentaje más un monto fijo por cobro
$platmia->feeRates->create([
    'provider' => 'getnet',
    'kind' => 'processing',
    'funding' => 'credit',
    'brand' => 'visa',
    'provider_store_id' => '12345678',
    'rate' => 0.94,
    'fixed_amount' => 100,
    'starts_on' => '2026-12-01',
]);
```

## Errores

Cuando la API responde con un error, el SDK lanza una `ResponseException` de la clase de su `type`. Trae el `errorCode`, que es estable y puedes usar en tu código, y el `requestId`, que nos ayuda a encontrar tu solicitud si escribes a soporte.

```php
use Platmia\ErrorCode;
use Platmia\Exception\ConnectionException;
use Platmia\Exception\InvalidRequestException;

try {
    $platmia->payments->cancel($payment['id']);
} catch (InvalidRequestException $error) {
    if ($error->errorCode !== ErrorCode::INVALID_STATE) {
        throw $error;
    }
    // El pago ya terminó: no hay nada que cancelar
} catch (ConnectionException) {
    // No hubo respuesta: consulta el pago antes de decidir
}
```

Todas están en `Platmia\Exception`:

| Clase | Cuándo |
| --- | --- |
| `InvalidRequestException` | La solicitud no es válida, o el objeto no existe. `errorCode` dice por qué y `messages` qué campo. |
| `AuthenticationException` | Falta la API Key o no es válida. |
| `IdempotencyException` | La clave de idempotencia ya se usó para otra solicitud. |
| `RateLimitException` | Demasiadas solicitudes. |
| `ApiException` | Algo falló del lado de Platmia. |
| `ConnectionException` | No fue posible comunicarse con la API, o no respondió a tiempo. |
| `WaitTimeoutException` | La espera de un pago terminó sin su resultado. Trae el pago, que sigue vivo. |
| `SignatureVerificationException` | Un webhook cuya firma falta, no coincide o es demasiado antigua. |

Todas extienden `PlatmiaException`. El significado de cada código está en [Errores](https://platmia.com/docs/errores) y en `Platmia\ErrorCode`.

## Reintentos y tiempos de espera

El SDK reintenta por ti, hasta 2 veces y con una pausa creciente, lo que es seguro repetir: las consultas, las actualizaciones, y la creación de un pago o de un reembolso, que viajan con su clave de idempotencia. Cada solicitud espera hasta 30 segundos; un reembolso, hasta 70, porque en algunos terminales el cliente debe presentar su tarjeta. Si la API pide una pausa antes de reintentar, el SDK la respeta cuando es de hasta 8 segundos; con una mayor, recibes el error de inmediato. Los tiempos van en segundos.

```php
$platmia = new \Platmia\Client((string) getenv('PLATMIA_API_KEY'), maxRetries: 3, timeout: 20);

// O sólo para una solicitud
$platmia->payments->get($payment['id'], maxRetries: 0, timeout: 5);
```

## Tipos

El SDK describe cada objeto, parámetro y estado de la API para PHPStan, Psalm y tu editor. Para usar uno en tu código:

```php
/**
 * @phpstan-import-type Payment from \Platmia\Types
 */
final class Orders
{
    /** @param Payment $payment */
    public function deliver(array $payment): void
    {
    }
}
```

## Documentación

- [Inicio rápido](https://platmia.com/docs/inicio-rapido)
- [Ciclo de vida de un pago](https://platmia.com/docs/ciclo-de-vida)
- [Proveedores](https://platmia.com/docs/proveedores): qué ofrece cada uno
- [Conciliación](https://platmia.com/docs/conciliacion): lo que tus proveedores te cobraron, te deben y te pagaron
- [Referencia de la API](https://platmia.com/docs/api/terminales)
