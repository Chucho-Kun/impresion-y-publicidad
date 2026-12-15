<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\RestApi;

/**
 * Replicates chriskacerguis/RestServer key validation + request logging for CI4.
 */
class ApiAuth implements FilterInterface
{
    private int $logId = 0;
    private float $startTime = 0.0;

    public function before(RequestInterface $request, $arguments = null)
    {
        $config    = config(RestApi::class);
        $this->startTime = microtime(true);
        $db        = db_connect();
        $apiKey    = $this->detectApiKey($request, $config->keyName);
        $row       = null;
        $authorized = true;

        if ($config->enableKeys) {
            $authorized = false;

            if ($apiKey !== '' && $apiKey !== null) {
                $row = $db->table($config->keysTable)
                    ->where($config->keyColumn, $apiKey)
                    ->get()
                    ->getRow();

                if ($row !== null) {
                    $authorized = true;

                    if (! empty($row->is_private_key)) {
                        $authorized = false;
                        if (isset($row->ip_addresses) && $row->ip_addresses !== '') {
                            $ip = $request instanceof IncomingRequest
                                ? $request->getIPAddress()
                                : ($_SERVER['REMOTE_ADDR'] ?? '');
                            foreach (explode(',', $row->ip_addresses) as $allowedIp) {
                                if ($ip === trim($allowedIp)) {
                                    $authorized = true;
                                    break;
                                }
                            }
                        }
                    }
                }
            }
        }

        $storedKey = $row !== null && isset($row->{$config->keyColumn})
            ? $row->{$config->keyColumn}
            : '';

        if ($config->enableLogging) {
            $params = $this->requestParams($request);
            $db->table($config->logsTable)->insert([
                'uri'        => ltrim($request instanceof IncomingRequest ? $request->getPath() : '', '/'),
                'method'     => strtolower($request instanceof IncomingRequest ? $request->getMethod() : 'get'),
                'params'     => $params !== [] ? ($config->logsJsonParams ? json_encode($params) : serialize($params)) : null,
                'api_key'    => $storedKey,
                'ip_address' => $request instanceof IncomingRequest ? $request->getIPAddress() : ($_SERVER['REMOTE_ADDR'] ?? ''),
                'time'       => time(),
                'authorized' => $authorized ? '1' : '0',
            ]);
            $this->logId = (int) $db->insertID();
        }

        if ($config->enableKeys && ! $authorized) {
            $body = json_encode([
                $config->statusFieldName  => false,
                $config->messageFieldName => 'Invalid API key ',
            ], JSON_UNESCAPED_UNICODE);

            if ($this->logId > 0) {
                $db->table($config->logsTable)
                    ->where('id', $this->logId)
                    ->update([
                        'response_code' => 403,
                        'rtime'         => microtime(true) - $this->startTime,
                    ]);
            }

            return service('response')
                ->setStatusCode(403)
                ->setHeader('Content-Type', 'application/json; charset=UTF-8')
                ->setBody($body);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        if ($this->logId > 0) {
            $config = config(RestApi::class);
            db_connect()->table($config->logsTable)
                ->where('id', $this->logId)
                ->update([
                    'response_code' => $response->getStatusCode(),
                    'rtime'         => microtime(true) - $this->startTime,
                ]);
        }

        return $response;
    }

    private function detectApiKey(RequestInterface $request, string $keyName): string
    {
        $key = $request->getHeaderLine($keyName);
        if ($key !== '') {
            return $key;
        }

        if ($request instanceof IncomingRequest) {
            $var = $request->getVar($keyName);
            if (is_string($var) && $var !== '') {
                return $var;
            }

            $contentType = $request->getHeaderLine('Content-Type');
            $body        = (string) $request->getBody();
            if (stripos($contentType, 'json') !== false || str_starts_with(ltrim($body), '{')) {
                $json = json_decode($body, true);
                if (is_array($json) && isset($json[$keyName]) && is_string($json[$keyName])) {
                    return $json[$keyName];
                }
            }
        }

        return '';
    }

    private function requestParams(RequestInterface $request): array
    {
        $params = [];
        if ($request instanceof IncomingRequest) {
            $get    = $request->getGet();
            $params = is_array($get) ? $get : [];
            $method = strtoupper($request->getMethod());
            $body   = (string) $request->getBody();
            $data   = [];

            $contentType = $request->getHeaderLine('Content-Type');
            if (stripos($contentType, 'json') !== false || str_starts_with(ltrim($body), '{') || str_starts_with(ltrim($body), '[')) {
                $decoded = json_decode($body, true);
                if (is_array($decoded)) {
                    $data = $decoded;
                }
            } elseif ($method === 'POST') {
                $post = $request->getPost();
                $data = is_array($post) ? $post : [];
            } elseif ($body !== '') {
                parse_str($body, $data);
            }

            $params = array_merge($params, is_array($data) ? $data : []);
        }

        return $params;
    }
}
