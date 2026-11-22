
<?php

require_once __DIR__ . '/api-config.php';

function geminiGenerate(
    array $contents,
    string $systemInstruction = ''
): string {

    if (!function_exists('curl_init')) {
        throw new RuntimeException(
            'The PHP cURL extension is not enabled.'
        );
    }

    if (empty($contents)) {
        throw new InvalidArgumentException(
            'The conversation contents are empty.'
        );
    }

    if (
        !defined('GEMINI_API_KEY') ||
        GEMINI_API_KEY === '' ||
        GEMINI_API_KEY === 'PASTE_YOUR_REAL_API_KEY_HERE'
    ) {
        throw new RuntimeException(
            'The Gemini API key has not been configured.'
        );
    }

    if (!defined('GEMINI_MODEL') || GEMINI_MODEL === '') {
        throw new RuntimeException(
            'The Gemini model has not been configured.'
        );
    }

    $requestData = [
        'contents' => $contents,
        'generationConfig' => [
            'temperature' => 0.7,
            'maxOutputTokens' => 2048
        ]
    ];

    if ($systemInstruction !== '') {
        $requestData['systemInstruction'] = [
            'parts' => [
                ['text' => $systemInstruction]
            ]
        ];
    }

    $jsonBody = json_encode(
        $requestData,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

    if ($jsonBody === false) {
        throw new RuntimeException(
            'Could not prepare the Gemini request.'
        );
    }

    $url = 'https://generativelanguage.googleapis.com/v1beta/models/'
        . rawurlencode(GEMINI_MODEL)
        . ':generateContent';

    $maxAttempts = 2;

    for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {

        $curl = curl_init($url);

        if ($curl === false) {
            throw new RuntimeException(
                'Could not initialize the Gemini connection.'
            );
        }

        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonBody,

            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-goog-api-key: ' . GEMINI_API_KEY
            ],

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 45,
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,

            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,

            CURLOPT_FOLLOWLOCATION => false
        ]);

        $responseBody = curl_exec($curl);

        $curlError = curl_error($curl);
        $curlErrorNumber = curl_errno($curl);
        $httpStatus = curl_getinfo(
            $curl,
            CURLINFO_HTTP_CODE
        );

        curl_close($curl);

        if ($responseBody === false) {

            error_log(
                'Knovera Gemini cURL error. Attempt: ' .
                    $attempt .
                    ' | Error number: ' . $curlErrorNumber .
                    ' | Message: ' . $curlError
            );

            if (
                $curlErrorNumber === CURLE_OPERATION_TIMEDOUT &&
                $attempt < $maxAttempts
            ) {
                sleep(2);
                continue;
            }

            throw new RuntimeException(
                'Could not connect to the AI service. Please try again.'
            );
        }

        $responseData = json_decode($responseBody, true);

        if (!is_array($responseData)) {

            error_log(
                'Knovera Gemini returned invalid JSON. HTTP: ' .
                    $httpStatus
            );

            throw new RuntimeException(
                'The AI service returned an invalid response.'
            );
        }

        if ($httpStatus < 200 || $httpStatus >= 300) {

            $googleError = $responseData['error']['message']
                ?? 'No error message provided by Google.';

            $googleStatus = $responseData['error']['status']
                ?? 'Unknown';

            error_log(
                'Knovera Gemini HTTP error. HTTP: ' .
                    $httpStatus .
                    ' | Status: ' . $googleStatus .
                    ' | Message: ' . $googleError .
                    ' | Attempt: ' . $attempt
            );

            if (
                in_array($httpStatus, [500, 502, 503, 504], true) &&
                $attempt < $maxAttempts
            ) {
                sleep(2);
                continue;
            }

            throw new RuntimeException(
                'The AI service could not process your request. Please try again.'
            );
        }

        $parts = $responseData['candidates'][0]['content']['parts'] ?? [];

        $answer = '';

        foreach ($parts as $part) {
            if (isset($part['text']) && is_string($part['text'])) {
                $answer .= $part['text'];
            }
        }

        $answer = trim($answer);

        if ($answer === '') {
            throw new RuntimeException(
                'The AI service did not return a usable answer.'
            );
        }

        return $answer;
    }

    throw new RuntimeException(
        'The AI service could not process your request. Please try again.'
    );
}
