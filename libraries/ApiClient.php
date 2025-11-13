<?php
// libraries/ApiClient.php
class ApiClient {
    private $base;

    public function __construct($base) {
        $this->base = rtrim($base, '/') . '/';
    }

    public function get($path) {
        $url = $this->base . ltrim($path, '/');
        $opts = [
            "http" => [
                "method" => "GET",
                "header" => "User-Agent: app-estacion/1.0\r\n"
            ]
        ];
        $context = stream_context_create($opts);
        $content = @file_get_contents($url, false, $context);
        if ($content === false) return null;
        $json = json_decode($content, true);
        return $json;
    }
}
