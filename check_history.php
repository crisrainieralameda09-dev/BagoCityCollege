<?php
$map = json_decode(file_get_contents('history_map.json'), true);
$targets = array_merge(
    glob('resources/views/*.blade.php'),
    ['resources/views/partials/site-footer.blade.php'],
    glob('resources/views/admin/*/*.blade.php'),
    ['resources/views/admin/dashboard.blade.php']
);

// Build suffix lookup: path suffix => info
$suffix = [];
foreach ($map as $res => $info) {
    $rp = urldecode((string) parse_url($res, PHP_URL_PATH));
    $suffix[$rp] = $info;
}

foreach ($targets as $t) {
    $norm = '/' . str_replace('\\', '/', $t);
    $found = null;
    foreach ($suffix as $rp => $info) {
        if (str_ends_with($rp, $norm) && str_contains($rp, 'BagoCityCollege')) {
            $found = $info;
            break;
        }
    }
    if ($found) {
        $last = end($found['entries']);
        echo str_pad($t, 58) . ' n:' . count($found['entries']) . ' last:' . $last['id'] . ' @' . $last['timestamp'] . PHP_EOL;
    } else {
        echo str_pad($t, 58) . ' NO HISTORY' . PHP_EOL;
    }
}
