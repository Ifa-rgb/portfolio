<?php
/**
 * Performance Optimization Class
 * Handle caching, image optimization, and performance monitoring
 */

class Performance {
    private $cacheDir;
    private $cacheEnabled;
    
    public function __construct() {
        $this->cacheDir = __DIR__ . '/../cache/';
        $this->cacheEnabled = true;
        
        // Create cache directory if it doesn't exist
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }
    
    /**
     * Cache content with expiration
     */
    public function cache($key, $content, $expiration = 3600) {
        if (!$this->cacheEnabled) return false;
        
        $cacheFile = $this->cacheDir . md5($key) . '.cache';
        $cacheData = [
            'content' => $content,
            'created' => time(),
            'expiration' => $expiration
        ];
        
        return file_put_contents($cacheFile, serialize($cacheData)) !== false;
    }
    
    /**
     * Get cached content
     */
    public function getCache($key) {
        if (!$this->cacheEnabled) return false;
        
        $cacheFile = $this->cacheDir . md5($key) . '.cache';
        
        if (!file_exists($cacheFile)) {
            return false;
        }
        
        $cacheData = unserialize(file_get_contents($cacheFile));
        
        // Check if cache is expired
        if (time() - $cacheData['created'] > $cacheData['expiration']) {
            unlink($cacheFile);
            return false;
        }
        
        return $cacheData['content'];
    }
    
    /**
     * Clear cache
     */
    public function clearCache($pattern = '*') {
        $files = glob($this->cacheDir . $pattern . '.cache');
        $cleared = 0;
        
        foreach ($files as $file) {
            if (unlink($file)) {
                $cleared++;
            }
        }
        
        return $cleared;
    }
    
    /**
     * Minify HTML output
     */
    public function minifyHTML($html) {
        // Remove comments
        $html = preg_replace('/<!--(?!<!)[^\[>].*?-->/s', '', $html);
        
        // Remove extra whitespace
        $html = preg_replace('/\s+/', ' ', $html);
        
        // Remove whitespace around tags
        $html = preg_replace('/>\s+</', '><', $html);
        
        return trim($html);
    }
    
    /**
     * Compress and optimize images
     */
    public function optimizeImage($sourcePath, $destinationPath = null, $quality = 85) {
        if (!file_exists($sourcePath)) {
            return false;
        }
        
        $destinationPath = $destinationPath ?: $sourcePath;
        $imageInfo = getimagesize($sourcePath);
        
        if (!$imageInfo) {
            return false;
        }
        
        $mimeType = $imageInfo['mime'];
        
        switch ($mimeType) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($sourcePath);
                $result = imagejpeg($image, $destinationPath, $quality);
                break;
                
            case 'image/png':
                $image = imagecreatefrompng($sourcePath);
                imagealphablending($image, false);
                imagesavealpha($image, true);
                $result = imagepng($image, $destinationPath, 9);
                break;
                
            case 'image/gif':
                $image = imagecreatefromgif($sourcePath);
                $result = imagegif($image, $destinationPath);
                break;
                
            case 'image/webp':
                $image = imagecreatefromwebp($sourcePath);
                $result = imagewebp($image, $destinationPath, $quality);
                break;
                
            default:
                return false;
        }
        
        if (isset($image)) {
            imagedestroy($image);
        }
        
        return $result;
    }
    
    /**
     * Generate WebP version of image
     */
    public function generateWebP($sourcePath, $quality = 85) {
        if (!function_exists('imagewebp')) {
            return false;
        }
        
        $pathInfo = pathinfo($sourcePath);
        $webpPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';
        
        $imageInfo = getimagesize($sourcePath);
        if (!$imageInfo) return false;
        
        $mimeType = $imageInfo['mime'];
        
        switch ($mimeType) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($sourcePath);
                break;
            default:
                return false;
        }
        
        $result = imagewebp($image, $webpPath, $quality);
        imagedestroy($image);
        
        return $result ? $webpPath : false;
    }
    
    /**
     * Lazy loading image HTML
     */
    public function lazyImage($src, $alt = '', $class = '', $placeholder = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMSIgaGVpZ2h0PSIxIiB2aWV3Qm94PSIwIDAgMSAxIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIxIiBoZWlnaHQ9IjEiIGZpbGw9IiNGNUY1RjciLz48L3N2Zz4=') {
        
        $webpSrc = $this->getWebPVersion($src);
        
        $html = '<picture>';
        
        if ($webpSrc) {
            $html .= '<source data-srcset="' . htmlspecialchars($webpSrc) . '" type="image/webp">';
        }
        
        $html .= '<img src="' . htmlspecialchars($placeholder) . '" 
                      data-src="' . htmlspecialchars($src) . '" 
                      alt="' . htmlspecialchars($alt) . '" 
                      class="lazy ' . htmlspecialchars($class) . '" 
                      loading="lazy">';
        
        $html .= '</picture>';
        
        return $html;
    }
    
    /**
     * Get WebP version path if exists
     */
    private function getWebPVersion($imagePath) {
        $pathInfo = pathinfo($imagePath);
        $webpPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';
        
        if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($webpPath, '/'))) {
            return $webpPath;
        }
        
        return false;
    }
    
    /**
     * Monitor page load time
     */
    public function startTimer() {
        return microtime(true);
    }
    
    public function endTimer($startTime) {
        return microtime(true) - $startTime;
    }
    
    /**
     * Log performance metrics
     */
    public function logPerformance($page, $loadTime, $memoryUsage = null) {
        $memoryUsage = $memoryUsage ?: memory_get_peak_usage(true);
        
        $logData = [
            'page' => $page,
            'load_time' => $loadTime,
            'memory_usage' => $memoryUsage,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        $logFile = $this->cacheDir . 'performance.log';
        file_put_contents($logFile, json_encode($logData) . "\n", FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Get performance statistics
     */
    public function getPerformanceStats($days = 7) {
        $logFile = $this->cacheDir . 'performance.log';
        
        if (!file_exists($logFile)) {
            return [];
        }
        
        $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $stats = [];
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        foreach ($lines as $line) {
            $data = json_decode($line, true);
            
            if ($data && $data['timestamp'] >= $cutoffDate) {
                $page = $data['page'];
                
                if (!isset($stats[$page])) {
                    $stats[$page] = [
                        'count' => 0,
                        'total_time' => 0,
                        'total_memory' => 0,
                        'min_time' => PHP_FLOAT_MAX,
                        'max_time' => 0
                    ];
                }
                
                $stats[$page]['count']++;
                $stats[$page]['total_time'] += $data['load_time'];
                $stats[$page]['total_memory'] += $data['memory_usage'];
                $stats[$page]['min_time'] = min($stats[$page]['min_time'], $data['load_time']);
                $stats[$page]['max_time'] = max($stats[$page]['max_time'], $data['load_time']);
            }
        }
        
        // Calculate averages
        foreach ($stats as $page => &$stat) {
            $stat['avg_time'] = $stat['total_time'] / $stat['count'];
            $stat['avg_memory'] = $stat['total_memory'] / $stat['count'];
        }
        
        return $stats;
    }
}
?>