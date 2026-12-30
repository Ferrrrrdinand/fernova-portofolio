<?php
// ============================================================================
// FERNOVA DIGITAL STORE - PRODUCT CATALOG & VOUCHERS
// ============================================================================

$storeCategories = [
    'all' => 'All Products',
    'templates' => 'Web Templates',
    'modules' => 'PHP Modules',
    'gamehud' => 'Game HUDs',
    'uikits' => 'UI Kits',
];

$storeVouchers = [
    'FERNOVA10' => ['type' => 'percent', 'value' => 10, 'label' => '10% OFF'],
    'CYBER25'   => ['type' => 'fixed', 'value' => 25000, 'label' => 'Rp 25.000 OFF'],
];

$storeProducts = [
    [
        'id' => 'FN-TPL-01',
        'title' => 'CyberHUD Portfolio Pro (PHP 8)',
        'category' => 'templates',
        'badge' => 'BEST SELLER',
        'flash_sale' => true,
        'price' => 149000,
        'original_price' => 249000,
        'rating' => 4.9,
        'sold' => 320,
        'version' => 'v2.4.0',
        'tags' => ['PHP 8', 'HTML5 Canvas', 'Multi-Theme'],
        'desc' => 'Complete sci-fi & cyberpunk game HUD portfolio template with tactical radar, animated waveform comms, and modular PHP architecture.',
        'features' => ['3 Switchable Neon Themes', 'PHP JSON Comms API', 'Responsive Mobile & Desktop', 'Clean Modular Partials'],
    ],
    [
        'id' => 'FN-MOD-01',
        'title' => 'PHP Secure Auth & Role Guard Module',
        'category' => 'modules',
        'badge' => 'TOP RATED',
        'flash_sale' => true,
        'price' => 99000,
        'original_price' => 165000,
        'rating' => 5.0,
        'sold' => 215,
        'version' => 'v1.8.2',
        'tags' => ['PHP 8.2', 'CSRF', 'RBAC', 'PDO'],
        'desc' => 'Drop-in authentication module for PHP apps featuring Argon2id password hashing, rate limiting, CSRF tokens, and role-based access.',
        'features' => ['Argon2id Password Hashing', 'Login Rate Limiter', 'Role & Permission Middleware', 'Zero External Dependencies'],
    ],
    [
        'id' => 'FN-HUD-01',
        'title' => 'Neon Arena Game UI & Inventory Kit',
        'category' => 'gamehud',
        'badge' => 'NEW',
        'flash_sale' => false,
        'price' => 129000,
        'original_price' => 199000,
        'rating' => 4.8,
        'sold' => 148,
        'version' => 'v1.3.0',
        'tags' => ['RPG UI', 'Canvas', 'CSS Grid'],
        'desc' => 'Futuristic RPG inventory, quest log, health/mana/XP bars, and item inspector components ready for web games or dashboards.',
        'features' => ['Rarity Card System', 'Interactive Item Inspector', 'Quest Modal & Progress Bars', '60 FPS CSS Transitions'],
    ],
    [
        'id' => 'FN-MOD-02',
        'title' => 'QRIS & Webhook Payment Bridge (PHP)',
        'category' => 'modules',
        'badge' => 'HOT',
        'flash_sale' => true,
        'price' => 179000,
        'original_price' => 299000,
        'rating' => 4.9,
        'sold' => 190,
        'version' => 'v2.1.0',
        'tags' => ['PHP', 'Webhook', 'HMAC-SHA256'],
        'desc' => 'Ready-to-use PHP payment gateway bridge with signature verification, order status auto-unlock, and invoice receipt generator.',
        'features' => ['HMAC Signature Verification', 'Auto-Unlock Digital Delivery', 'JSON/MySQL Order Logger', 'Sandbox Test Mode Included'],
    ],
    [
        'id' => 'FN-UI-01',
        'title' => 'Fernova SaaS & Admin Dashboard UI Kit',
        'category' => 'uikits',
        'badge' => 'POPULAR',
        'flash_sale' => false,
        'price' => 119000,
        'original_price' => 189000,
        'rating' => 4.8,
        'sold' => 274,
        'version' => 'v3.0.1',
        'tags' => ['Midnight Blue', 'Dark UI', '40+ Components'],
        'desc' => 'Clean enterprise dark-mode UI kit styled in Fernova Midnight Blue & Nova Blue with analytics cards, tables, and modals.',
        'features' => ['40+ Reusable Components', 'Accessible Form Controls', 'Responsive Sidebar Layout', 'Figma + HTML/CSS Source'],
    ],
    [
        'id' => 'FN-TPL-02',
        'title' => 'Esports Tournament & Clan Portal',
        'category' => 'templates',
        'badge' => 'FEATURED',
        'flash_sale' => false,
        'price' => 159000,
        'original_price' => 240000,
        'rating' => 4.9,
        'sold' => 132,
        'version' => 'v1.5.0',
        'tags' => ['PHP', 'Bracket UI', 'Leaderboard'],
        'desc' => 'Complete gaming clan & tournament portal template with team registration, live bracket view, and match schedule.',
        'features' => ['Interactive Match Brackets', 'Team Roster Cards', 'Live Leaderboard Table', 'PHP Registration Handler'],
    ],
];

function formatRupiah(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function findProductById(array $products, string $id): ?array
{
    foreach ($products as $p) {
        if ($p['id'] === $id) {
            return $p;
        }
    }
    return null;
}
