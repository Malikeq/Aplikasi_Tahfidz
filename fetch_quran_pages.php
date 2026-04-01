<?php
/**
 * Improved script to fetch page-to-ayat mapping from Quran.com API
 * With better error handling and retry logic
 */

set_time_limit(0);
ini_set('default_socket_timeout', 30);

$pageData = [];
$cacheFile = __DIR__ . '/config/page_ayat_data_cache.json';

// Load existing cache if available
if (file_exists($cacheFile)) {
    $pageData = json_decode(file_get_contents($cacheFile), true) ?: [];
    echo "Loaded " . count($pageData) . " pages from cache\n";
}

echo "Fetching Quran page data from API...\n";

for ($page = 1; $page <= 604; $page++) {
    // Skip if already cached
    if (isset($pageData[$page])) {
        continue;
    }
    
    $url = "https://api.quran.com/api/v4/verses/by_page/{$page}";
    
    $retries = 3;
    $success = false;
    
    while ($retries > 0 && !$success) {
        $context = stream_context_create([
            'http' => [
                'timeout' => 10,
                'header' => "User-Agent: Mozilla/5.0\r\n"
            ]
        ]);
        
        $response = @file_get_contents($url, false, $context);
        
        if ($response === false) {
            $retries--;
            echo "Retry page {$page} ({$retries} left)\n";
            sleep(2);
            continue;
        }
        
        $data = json_decode($response, true);
        
        if (isset($data['verses']) && count($data['verses']) > 0) {
            $surahVerses = [];
            foreach ($data['verses'] as $verse) {
                $verseKey = $verse['verse_key'];
                list($surahNum, $verseNum) = explode(':', $verseKey);
                $surahNum = (int)$surahNum;
                $verseNum = (int)$verseNum;
                
                if (!isset($surahVerses[$surahNum])) {
                    $surahVerses[$surahNum] = ['start' => $verseNum, 'end' => $verseNum];
                } else {
                    $surahVerses[$surahNum]['end'] = $verseNum;
                }
            }
            $pageData[$page] = $surahVerses;
            $success = true;
        }
    }
    
    // Progress and save cache every 50 pages
    if ($page % 50 == 0) {
        echo "Processed page {$page}/604\n";
        file_put_contents($cacheFile, json_encode($pageData));
    }
    
    usleep(200000); // 200ms delay
}

// Final save
file_put_contents($cacheFile, json_encode($pageData));

echo "Generating PHP config file...\n";

$output = "<?php\n";
$output .= "// Page to Ayat mapping for Mushaf Madinah (604 pages)\n";
$output .= "// Generated from Quran.com API on " . date('Y-m-d H:i:s') . "\n";
$output .= "// Format: page => [surah_number => ['start' => start_ayah, 'end' => end_ayah], ...]\n\n";
$output .= "return " . var_export($pageData, true) . ";\n";

file_put_contents(__DIR__ . '/config/page_ayat_data.php', $output);

echo "Done! Generated config/page_ayat_data.php with " . count($pageData) . " pages\n";
