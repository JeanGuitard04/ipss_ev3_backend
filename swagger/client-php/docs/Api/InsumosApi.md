# OpenAPI\Client\InsumosApi

All URIs are relative to /backend, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**insumosGet()**](InsumosApi.md#insumosGet) | **GET** /insumos | Obtener lista de todos los insumos disponibles |
| [**insumosIdDelete()**](InsumosApi.md#insumosIdDelete) | **DELETE** /insumos/{id} | Eliminar un insumo |
| [**insumosIdGet()**](InsumosApi.md#insumosIdGet) | **GET** /insumos/{id} | Obtener un insumo específico por su ID |
| [**insumosIdPut()**](InsumosApi.md#insumosIdPut) | **PUT** /insumos/{id} | Actualizar un insumo existente |
| [**insumosPost()**](InsumosApi.md#insumosPost) | **POST** /insumos | Crear un nuevo insumo |


## `insumosGet()`

```php
insumosGet(): \OpenAPI\Client\Model\Insumo[]
```

Obtener lista de todos los insumos disponibles

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\InsumosApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);

try {
    $result = $apiInstance->insumosGet();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InsumosApi->insumosGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\OpenAPI\Client\Model\Insumo[]**](../Model/Insumo.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `insumosIdDelete()`

```php
insumosIdDelete($id): \OpenAPI\Client\Model\InsumosIdDelete200Response
```

Eliminar un insumo

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\InsumosApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 1; // int | ID del recurso

try {
    $result = $apiInstance->insumosIdDelete($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InsumosApi->insumosIdDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| ID del recurso | |

### Return type

[**\OpenAPI\Client\Model\InsumosIdDelete200Response**](../Model/InsumosIdDelete200Response.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `insumosIdGet()`

```php
insumosIdGet($id): \OpenAPI\Client\Model\Insumo
```

Obtener un insumo específico por su ID

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\InsumosApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 1; // int | ID del recurso

try {
    $result = $apiInstance->insumosIdGet($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InsumosApi->insumosIdGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| ID del recurso | |

### Return type

[**\OpenAPI\Client\Model\Insumo**](../Model/Insumo.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `insumosIdPut()`

```php
insumosIdPut($id, $insumo_update): \OpenAPI\Client\Model\InsumosIdPut200Response
```

Actualizar un insumo existente

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\InsumosApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 1; // int | ID del recurso
$insumo_update = new \OpenAPI\Client\Model\InsumoUpdate(); // \OpenAPI\Client\Model\InsumoUpdate

try {
    $result = $apiInstance->insumosIdPut($id, $insumo_update);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InsumosApi->insumosIdPut: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| ID del recurso | |
| **insumo_update** | [**\OpenAPI\Client\Model\InsumoUpdate**](../Model/InsumoUpdate.md)|  | |

### Return type

[**\OpenAPI\Client\Model\InsumosIdPut200Response**](../Model/InsumosIdPut200Response.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `insumosPost()`

```php
insumosPost($insumo_create): \OpenAPI\Client\Model\InsumosPost201Response
```

Crear un nuevo insumo

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\InsumosApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$insumo_create = new \OpenAPI\Client\Model\InsumoCreate(); // \OpenAPI\Client\Model\InsumoCreate

try {
    $result = $apiInstance->insumosPost($insumo_create);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InsumosApi->insumosPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **insumo_create** | [**\OpenAPI\Client\Model\InsumoCreate**](../Model/InsumoCreate.md)|  | |

### Return type

[**\OpenAPI\Client\Model\InsumosPost201Response**](../Model/InsumosPost201Response.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
