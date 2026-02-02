<?php

require_once __DIR__ . '/vendor/autoload.php';

use Playwright\Playwright;

function parse(){

    $context = Playwright::chromium([
        'headless' => false,
        'args' => [
            '--disable-blink-features=AutomationControlled',
            ],
    ]);
    
    $options = [
        'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        'viewport' => ['width' => 1920, 'height' => 1080],
        'locale' => 'ru-RU',
        'timezoneId' => 'Europe/Moscow'
    ];

    $page = $context->newPage($options);

    try {
        $page->goto('https://dodopizza.ru/abakan', [
            'waitUntil' => 'networkidle',
            'timeout' => 45000 // Увеличиваем таймаут
        ]);
        $page->screenshot(__DIR__.'/screen.png');
        $html  = $page->content();
        $title = $page->title();

        return $html;
    }
    catch(Exception $e) {
        error_log('error '. $e->getMessage());

        return null;
    } finally {
        if(isset($page)){
            $page->close();
        }

        // $context->close();

        // if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        //     exec('taskkill /F /IM chrome.exe 2>nul');
        //     exec('taskkill /F /IM chromedriver.exe 2>nul');
        // }
    }
}

$d = parse();
echo $d;
if($d){
    $dom = new DOMDocument();
    $load = @$dom->loadHTML($d);
    echo $load;
    // Title
    // $titles = $dom->getElementsByTagName('title');
    // echo "Title элементов: " . $titles->length . "<br>";
    // if ($titles->length > 0) {
    //     echo "Title: " . htmlspecialchars($titles->item(0)->nodeValue) . "<br>";
    // }
    
    // // Ссылки
    // $links = $dom->getElementsByTagName('a');
    // echo "Ссылок: " . $links->length . "<br>";
} else {
    printf('что-то пошло не так');
}

?>