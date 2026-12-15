<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * CodeIgniter 4 replacement for chriskacerguis\RestServer\RestController.
 * Keeps the old helpers ($this->post(), $this->put(), $this->response()) used by controllers.
 */
abstract class RestController extends BaseController
{
    use ResponseTrait;

    public const HTTP_OK = 200;
    public const HTTP_BAD_REQUEST = 400;
    public const HTTP_NOT_FOUND = 404;
    public const HTTP_UNAUTHORIZED = 401;
    public const HTTP_FORBIDDEN = 403;
    public const HTTP_METHOD_NOT_ALLOWED = 405;

    protected function requestData(): array
    {
        $rawBody     = (string) $this->request->getBody();
        $contentType = $this->request->getHeaderLine('Content-Type');
        $trimmed     = ltrim($rawBody);

        if (
            stripos($contentType, 'json') !== false
            || str_starts_with($trimmed, '{')
            || str_starts_with($trimmed, '[')
        ) {
            $decoded = json_decode($rawBody, true);

            return is_array($decoded) ? $decoded : [];
        }

        $method = strtoupper($this->request->getMethod());

        if ($method === 'POST') {
            $post = $this->request->getPost();

            return is_array($post) ? $post : [];
        }

        if ($rawBody !== '') {
            parse_str($rawBody, $data);

            return is_array($data) ? $data : [];
        }

        return [];
    }

    protected function get($key = null)
    {
        $data = array_merge($this->request->getGet() ?? [], $this->requestData());

        if ($key === null) {
            return $data;
        }

        return $data[$key] ?? null;
    }

    protected function post($key = null)
    {
        $data = $this->requestData();

        if ($key === null) {
            return $data;
        }

        return $data[$key] ?? null;
    }

    protected function put($key = null)
    {
        return $this->post($key);
    }

    protected function delete($key = null)
    {
        return $this->post($key);
    }

    protected function response($data = null, $http_code = null, $continue = false)
    {
        if ($data === null && $http_code === null) {
            $http_code = 404;
        }

        $status = (int) ($http_code ?: 200);
        $output = json_encode($data, JSON_UNESCAPED_UNICODE);
        $callback = $this->request->getGet('callback');

        if (
            ! empty($callback)
            && is_string($callback)
            && preg_match('/^[a-z_\$][a-z0-9\$_]*(\.[a-z_\$][a-z0-9\$_]*)*$/i', $callback)
        ) {
            $output = $callback.'('.$output.');';
        }

        return $this->response
            ->setStatusCode($status)
            ->setHeader('Content-Type', 'application/json; charset=UTF-8')
            ->setBody((string) $output);
    }
}
