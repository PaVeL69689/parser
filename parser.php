<?php

function parseWebsite($url) {
    $ch = curl_init();
    $headers = [
        'cache-control: no-cache',
        'cache-status: HIT',
        'sec-fetch-user: ?1',
        'accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3',
        'x-compress: null',
        'sec-fetch-site: none',
        'sec-fetch-mode: navigate',
        'accept-encoding: deflate, br',
        'accept-language: ru-RU,ru;q=0.9,en-US;q=0.8,en;q=0.7',
    ];
    $options = [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
        CURLOPT_SSL_VERIFYPEER => true, 
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_ENCODING => '',
        CURLOPT_HEADER => true, 
        CURLINFO_HEADER_OUT => false, 
        CURLOPT_COOKIEFILE => __DIR__ . './coocie.txt',
        CURLOPT_COOKIEJAR => __DIR__ . './coocie.txt',
        CURLOPT_HTTPHEADER => $headers,
    ];
    
    curl_setopt_array($ch, $options);
    $html = curl_exec($ch);
    
    if (curl_errno($ch)) {
        curl_close($ch);
        return ['error' => curl_error($ch)];
    }
    $info = curl_getinfo($ch);
    $error = curl_error($ch);
    $errno = curl_errno($ch);
    
    echo "<h3>Информация о запросе:</h3>";
    echo "cURL код ошибки: $errno<br>";
    echo "HTTP код ответа: " . ($info['http_code'] ?? 'N/A') . "<br>";
    echo "Content-Type: " . ($info['content_type'] ?? 'N/A') . "<br>";
    echo "Размер ответа: " . strlen($html) . " байт<br>";
    
    if ($errno) {
        curl_close($ch);
        echo "<h3>=== ОШИБКА CURL ===</h3>";
        return ['error' => curl_error($ch)];
    }

    $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $headers = substr($html, 0, $header_size);
    $html = substr($html, $header_size);

    curl_close($ch);

    $dom = new DOMDocument();
    @$dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
    
    $xpath = new DOMXPath($dom);
    
    $result = [
        'title' => '',
        'links' => [],
        'images' => []
    ];
    

    $titleNodes = $xpath->query('//title');
    if ($titleNodes->length > 0) {
        $result['title'] = $titleNodes->item(0)->nodeValue;
    }
    

    $linkNodes = $xpath->query('//a[@href]');
    foreach ($linkNodes as $node) {
        /** @var DOMElement $node */
        $result['links'][] = [
            'text' => trim($node->textContent),
            'href' => $node->getAttribute('href'),
        ];
    }
    

    $imgNodes = $xpath->query('//img');
    foreach ($imgNodes as $node) {
        /** @var DOMElement $node */
        $result['images'][] = [
            'src' => $node->getAttribute('src'),
            'alt' => $node->getAttribute('alt'),
        ];
    }
    
    return $result;
}

// Использование
$data = parseWebsite('https://example.com');
echo "<pre>";
print_r($data);
echo "</pre>";
?>