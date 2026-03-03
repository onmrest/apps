<?php
/**
 * كارز اوكشن - Helper Functions
 */

require_once __DIR__ . '/db.php';

// XSS-safe output
function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Get setting value
function getSetting(string $key, string $default = ''): string {
    static $cache = [];
    if (!isset($cache[$key])) {
        $stmt = getDB()->prepare("SELECT value FROM settings WHERE key = ?");
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        $cache[$key] = $row ? $row['value'] : $default;
    }
    return $cache[$key];
}

// Format price
function formatPrice(float $price): string {
    return '$' . number_format($price, 0, '.', ',');
}

// Format mileage
function formatMileage(int $miles): string {
    return number_format($miles, 0, '.', ',') . ' ميل';
}

// Stars HTML
function starsHtml(int $rating): string {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $color = $i <= $rating ? 'var(--primary)' : 'rgba(255,255,255,0.15)';
        $html .= '<svg width="18" height="18" viewBox="0 0 24 24" fill="' . $color . '"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';
    }
    return $html;
}

// Get cars with optional filters
function getCars(array $filters = [], int $limit = 0, int $offset = 0): array {
    $db = getDB();
    $where = ["status = 'active'"];
    $params = [];

    if (!empty($filters['category']) && $filters['category'] !== 'all') {
        $where[] = "(category = ? OR category = 'all')";
        $params[] = $filters['category'];
    }
    if (!empty($filters['market']) && $filters['market'] !== 'both') {
        $where[] = "(market = ? OR market = 'both')";
        $params[] = $filters['market'];
    }
    if (!empty($filters['featured'])) {
        $where[] = "featured = 1";
    }
    if (!empty($filters['search'])) {
        $where[] = "(name LIKE ? OR make LIKE ? OR model LIKE ? OR description LIKE ?)";
        $s = '%' . $filters['search'] . '%';
        $params = array_merge($params, [$s, $s, $s, $s]);
    }
    if (!empty($filters['fuel_type'])) {
        $where[] = "fuel_type = ?";
        $params[] = $filters['fuel_type'];
    }
    if (!empty($filters['min_price'])) {
        $where[] = "(price >= ? OR starting_price >= ?)";
        $params[] = $filters['min_price'];
        $params[] = $filters['min_price'];
    }
    if (!empty($filters['max_price'])) {
        $where[] = "(price <= ? OR starting_price <= ?)";
        $params[] = $filters['max_price'];
        $params[] = $filters['max_price'];
    }

    $sql = "SELECT * FROM cars WHERE " . implode(' AND ', $where) . " ORDER BY sort_order ASC, featured DESC, created_at DESC";
    if ($limit > 0) {
        $sql .= " LIMIT $limit OFFSET $offset";
    }

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Count cars with filters
function countCars(array $filters = []): int {
    $db = getDB();
    $where = ["status = 'active'"];
    $params = [];

    if (!empty($filters['category']) && $filters['category'] !== 'all') {
        $where[] = "(category = ? OR category = 'all')";
        $params[] = $filters['category'];
    }
    if (!empty($filters['market']) && $filters['market'] !== 'both') {
        $where[] = "(market = ? OR market = 'both')";
        $params[] = $filters['market'];
    }
    if (!empty($filters['search'])) {
        $where[] = "(name LIKE ? OR make LIKE ? OR model LIKE ? OR description LIKE ?)";
        $s = '%' . $filters['search'] . '%';
        $params = array_merge($params, [$s, $s, $s, $s]);
    }
    if (!empty($filters['fuel_type'])) {
        $where[] = "fuel_type = ?";
        $params[] = $filters['fuel_type'];
    }

    $sql = "SELECT COUNT(*) FROM cars WHERE " . implode(' AND ', $where);
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return (int)$stmt->fetchColumn();
}

// Get approved reviews
function getReviews(bool $featuredOnly = false, int $limit = 0): array {
    $db = getDB();
    $where = "status = 'approved'";
    if ($featuredOnly) $where .= " AND featured = 1";
    $sql = "SELECT * FROM reviews WHERE $where ORDER BY created_at DESC";
    if ($limit > 0) $sql .= " LIMIT $limit";
    return $db->query($sql)->fetchAll();
}

// Car placeholder SVG
function carPlaceholderSvg(string $color = '#c9a84c'): string {
    return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 250'%3E%3Crect width='400' height='250' fill='%23141425'/%3E%3Cellipse cx='200' cy='180' rx='180' ry='20' fill='%231a1a2e' opacity='.5'/%3E%3Cpath d='M80 160 L100 110 Q110 90 130 85 L180 75 Q200 70 220 75 L270 85 Q290 90 300 110 L320 160 Z' fill='%231e1e35' stroke='%23c9a84c' stroke-width='2'/%3E%3Cpath d='M110 110 L130 80 L270 80 L290 110 Z' fill='%23c9a84c' opacity='.15'/%3E%3Crect x='75' y='155' width='250' height='25' rx='8' fill='%231e1e35' stroke='%23c9a84c' stroke-width='1.5'/%3E%3Ccircle cx='125' cy='175' r='20' fill='%230f0f1a' stroke='%23c9a84c' stroke-width='2'/%3E%3Ccircle cx='125' cy='175' r='10' fill='%23c9a84c' opacity='.3'/%3E%3Ccircle cx='275' cy='175' r='20' fill='%230f0f1a' stroke='%23c9a84c' stroke-width='2'/%3E%3Ccircle cx='275' cy='175' r='10' fill='%23c9a84c' opacity='.3'/%3E%3Crect x='85' y='125' width='45' height='28' rx='4' fill='%23c9a84c' opacity='.15' stroke='%23c9a84c' stroke-width='1'/%3E%3Crect x='170' y='118' width='60' height='35' rx='4' fill='%23c9a84c' opacity='.12' stroke='%23c9a84c' stroke-width='1'/%3E%3Crect x='270' y='125' width='45' height='28' rx='4' fill='%23c9a84c' opacity='.15' stroke='%23c9a84c' stroke-width='1'/%3E%3C/svg%3E";
}

// Render car image
function carImageHtml(array $car, string $classes = ''): string {
    if (!empty($car['image']) && file_exists(dirname(__DIR__) . '/uploads/cars/' . $car['image'])) {
        return '<img src="' . BASE_URL . '/uploads/cars/' . h($car['image']) . '" alt="' . h($car['name']) . '" class="' . $classes . '" loading="lazy">';
    }
    return '<img src="' . carPlaceholderSvg() . '" alt="' . h($car['name']) . '" class="' . $classes . '" loading="lazy" style="width:100%;height:100%;object-fit:cover;">';
}

// CSRF token
function csrfToken(): string {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(string $token): bool {
    if (session_status() === PHP_SESSION_NONE) session_start();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Pagination helper
function buildPagination(int $total, int $perPage, int $currentPage, string $baseUrl): string {
    $totalPages = (int)ceil($total / $perPage);
    if ($totalPages <= 1) return '';

    $html = '<div class="pagination">';
    if ($currentPage > 1) {
        $html .= '<a href="' . $baseUrl . '&page=' . ($currentPage - 1) . '" class="pagination__btn">&#8249; السابق</a>';
    }

    for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++) {
        $active = $i === $currentPage ? ' active' : '';
        $html .= '<a href="' . $baseUrl . '&page=' . $i . '" class="pagination__btn' . $active . '">' . $i . '</a>';
    }

    if ($currentPage < $totalPages) {
        $html .= '<a href="' . $baseUrl . '&page=' . ($currentPage + 1) . '" class="pagination__btn">التالي &#8250;</a>';
    }
    $html .= '</div>';
    return $html;
}

// Base URL constant
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    $base = rtrim($protocol . '://' . $host . $script, '/');
    // If we're in admin/ or api/ subfolder, go up one level
    if (basename(dirname($_SERVER['SCRIPT_FILENAME'] ?? '')) === 'admin' ||
        basename(dirname($_SERVER['SCRIPT_FILENAME'] ?? '')) === 'api') {
        $base = dirname($base);
    }
    define('BASE_URL', rtrim($base, '/'));
}
