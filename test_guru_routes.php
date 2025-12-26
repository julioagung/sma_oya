<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING GURU ROUTES ===\n\n";

try {
    // Test if the route exists
    $routes = Route::getRoutes();
    $guruKelasRoute = null;
    
    foreach ($routes as $route) {
        if ($route->getName() === 'guru.kelas.siswa') {
            $guruKelasRoute = $route;
            break;
        }
    }
    
    if ($guruKelasRoute) {
        echo "✅ Route 'guru.kelas.siswa' found\n";
        echo "   URI: " . $guruKelasRoute->uri() . "\n";
        echo "   Methods: " . implode(', ', $guruKelasRoute->methods()) . "\n";
        echo "   Action: " . $guruKelasRoute->getActionName() . "\n";
    } else {
        echo "❌ Route 'guru.kelas.siswa' not found\n";
    }
    
    // Test URL generation
    try {
        $testUrl = route('guru.kelas.siswa', ['id' => 1]);
        echo "✅ URL generation works: {$testUrl}\n";
    } catch (Exception $e) {
        echo "❌ URL generation failed: " . $e->getMessage() . "\n";
    }
    
    echo "\n=== GURU ROUTE TEST COMPLETED ===\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}