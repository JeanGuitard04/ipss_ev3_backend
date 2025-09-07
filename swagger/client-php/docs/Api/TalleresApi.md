# OpenAPI\Client\TalleresApi

All URIs are relative to /backend, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**talleresGet()**](TalleresApi.md#talleresGet) | **GET** /talleres | Obtener lista de todos los talleres disponibles |
| [**talleresIdDelete()**](TalleresApi.md#talleresIdDelete) | **DELETE** /talleres/{id} | Eliminar un taller |
| [**talleresIdGet()**](TalleresApi.md#talleresIdGet) | **GET** /talleres/{id} | Obtener un taller específico por su ID |
| [**talleresIdPut()**](TalleresApi.md#talleresIdPut) | **PUT** /talleres/{id} | Actualizar un taller existente |
| [**talleresPost()**](TalleresApi.md#talleresPost) | **POST** /talleres | Crear un nuevo taller |


## `talleresGet()`

```php
talleresGet(): \OpenAPI\Client\Model\Taller[]
```

Obtener lista de todos los talleres disponibles

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\TalleresApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);

try {
    $result = $apiInstance->talleresGet();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TalleresApi->talleresGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\OpenAPI\Client\Model\Taller[]**](../Model/Taller.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `talleresIdDelete()`

```php
talleresIdDelete($id): \OpenAPI\Client\Model\TalleresIdDelete200Response
```

Eliminar un taller

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\TalleresApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 1; // int | ID del recurso

try {
    $result = $apiInstance->talleresIdDelete($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TalleresApi->talleresIdDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| ID del recurso | |

### Return type

[**\OpenAPI\Client\Model\TalleresIdDelete200Response**](../Model/TalleresIdDelete200Response.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `talleresIdGet()`

```php
talleresIdGet($id): \OpenAPI\Client\Model\Taller
```

Obtener un taller específico por su ID

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\TalleresApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 1; // int | ID del recurso

try {
    $result = $apiInstance->talleresIdGet($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TalleresApi->talleresIdGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| ID del recurso | |

### Return type

[**\OpenAPI\Client\Model\Taller**](../Model/Taller.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `talleresIdPut()`

```php
talleresIdPut($id, $taller_update): \OpenAPI\Client\Model\TalleresIdPut200Response
```

Actualizar un taller existente

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\TalleresApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$id = 1; // int | ID del recurso
$taller_update = new \OpenAPI\Client\Model\TallerUpdate(); // \OpenAPI\Client\Model\TallerUpdate

try {
    $result = $apiInstance->talleresIdPut($id, $taller_update);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TalleresApi->talleresIdPut: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| ID del recurso | |
| **taller_update** | [**\OpenAPI\Client\Model\TallerUpdate**](../Model/TallerUpdate.md)|  | |

### Return type

[**\OpenAPI\Client\Model\TalleresIdPut200Response**](../Model/TalleresIdPut200Response.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `talleresPost()`

```php
talleresPost($taller_create): \OpenAPI\Client\Model\TalleresPost201Response
```

Crear un nuevo taller

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new OpenAPI\Client\Api\TalleresApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$taller_create = new \OpenAPI\Client\Model\TallerCreate(); // \OpenAPI\Client\Model\TallerCreate

try {
    $result = $apiInstance->talleresPost($taller_create);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TalleresApi->talleresPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **taller_create** | [**\OpenAPI\Client\Model\TallerCreate**](../Model/TallerCreate.md)|  | |

### Return type

[**\OpenAPI\Client\Model\TalleresPost201Response**](../Model/TalleresPost201Response.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
