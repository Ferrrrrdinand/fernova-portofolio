<?php
// ============================================================================
// FERNOVA DIGITAL STORE - PRODUCT CATALOG & VOUCHERS
// ============================================================================

$storeCategories = [
    'all' => 'All Products',
    'templates' => 'Web Templates',
    'modules' => 'Navigation & UI Modules',
];

$storeVouchers = [
    'FERNOVA10' => ['type' => 'percent', 'value' => 10, 'label' => '10% OFF'],
    'CYBER25'   => ['type' => 'fixed', 'value' => 25000, 'label' => 'Rp 25.000 OFF'],
];

$storeProducts = [
    [
        'id' => 'FN-TPL-01',
        'title' => 'UMKM Culinary Storefront + WhatsApp Order',
        'category' => 'templates',
        'badge' => 'READY SITE',
        'flash_sale' => true,
        'price' => 149000,
        'original_price' => 249000,
        'rating' => 4.9,
        'sold' => 320,
        'version' => 'v1.0',
        'preview_url' => 'catalog_items/templates/umkm-culinary-store/',
        'tags' => ['HTML5', 'WhatsApp Cart', 'Responsive'],
        'desc' => 'Food and beverage storefront with item selection, automatic total calculation, and direct WhatsApp order checkout.',
        'features' => ['Menu grid with category tags', 'Live order item counter', 'Auto-formatted WhatsApp order link', 'Zero framework dependencies'],
    ],
    [
        'id' => 'FN-TPL-02',
        'title' => 'Digital Wedding & Event Invitation + RSVP',
        'category' => 'templates',
        'badge' => 'BEST SELLER',
        'flash_sale' => true,
        'price' => 129000,
        'original_price' => 199000,
        'rating' => 4.9,
        'sold' => 410,
        'version' => 'v1.2',
        'preview_url' => 'catalog_items/templates/event-wedding-invite/',
        'tags' => ['Countdown', 'RSVP Form', 'Event'],
        'desc' => 'Single-page event invitation with live countdown timer and guest attendance RSVP form.',
        'features' => ['Real-time countdown timer', 'Attendance RSVP confirmation form', 'Clean serif typography layout', 'Mobile-friendly spacing'],
    ],
    [
        'id' => 'FN-TPL-03',
        'title' => 'Agency & Business Company Profile',
        'category' => 'templates',
        'badge' => 'READY SITE',
        'flash_sale' => false,
        'price' => 159000,
        'original_price' => 240000,
        'rating' => 4.8,
        'sold' => 185,
        'version' => 'v1.1',
        'preview_url' => 'catalog_items/templates/company-profile-agency/',
        'tags' => ['Company Profile', 'Grid', 'Fast Load'],
        'desc' => 'Business landing page with hero metrics, service cards, and simple top navigation.',
        'features' => ['Hero section with key metrics', '3-column service overview', 'Responsive mobile stacking', 'Ready for cPanel hosting'],
    ],
    [
        'id' => 'FN-MOD-01',
        'title' => 'Nav Module: Floating Bottom Glass Dock',
        'category' => 'modules',
        'badge' => 'NAV DESIGN',
        'flash_sale' => true,
        'price' => 79000,
        'original_price' => 129000,
        'rating' => 5.0,
        'sold' => 240,
        'version' => 'v1.0',
        'preview_url' => 'catalog_items/modules/nav-floating-dock/',
        'tags' => ['Dock Nav', 'Hover Zoom', 'Tooltips'],
        'desc' => 'Bottom-centered floating dock bar with icon hover magnification, label tooltips, and active dot indicator.',
        'features' => ['Fixed bottom pill layout', 'Scale-up hover animation', 'Tooltip labels on hover', 'Active view switcher'],
    ],
    [
        'id' => 'FN-MOD-02',
        'title' => 'Nav Module: Collapsible Admin Sidebar',
        'category' => 'modules',
        'badge' => 'NAV DESIGN',
        'flash_sale' => true,
        'price' => 89000,
        'original_price' => 149000,
        'rating' => 4.9,
        'sold' => 295,
        'version' => 'v1.4',
        'preview_url' => 'catalog_items/modules/nav-sidebar-collapsible/',
        'tags' => ['Sidebar', 'Ctrl+B', 'Submenu'],
        'desc' => 'Left-rail admin navigation that collapses to icon-only width via button click or Ctrl+B, with expandable submenus.',
        'features' => ['Collapsible 250px to 68px rail', 'Keyboard shortcut (Ctrl+B)', 'Expandable nested submenu', 'Active route highlighting'],
    ],
    [
        'id' => 'FN-MOD-03',
        'title' => 'Nav Module: Multi-Column Mega Menu',
        'category' => 'modules',
        'badge' => 'NAV DESIGN',
        'flash_sale' => false,
        'price' => 95000,
        'original_price' => 159000,
        'rating' => 4.8,
        'sold' => 176,
        'version' => 'v1.1',
        'preview_url' => 'catalog_items/modules/nav-mega-menu/',
        'tags' => ['Mega Menu', 'Multi-Column', 'Store'],
        'desc' => 'Full-width dropdown mega menu with 3-column category links and a featured promo block for large catalogs.',
        'features' => ['Full-width dropdown panel', '3-column grouped links', 'Featured promo card slot', 'Click-to-select route feedback'],
    ],
    [
        'id' => 'FN-MOD-04',
        'title' => 'Nav Module: Command Palette (Ctrl+K)',
        'category' => 'modules',
        'badge' => 'NAV DESIGN',
        'flash_sale' => false,
        'price' => 99000,
        'original_price' => 165000,
        'rating' => 5.0,
        'sold' => 210,
        'version' => 'v1.0',
        'preview_url' => 'catalog_items/modules/nav-command-palette/',
        'tags' => ['Ctrl+K', 'Search Nav', 'Keyboard'],
        'desc' => 'Minimal top bar paired with a searchable Ctrl+K command palette modal for fast route jumping.',
        'features' => ['Ctrl+K & Escape keyboard support', 'Live route filtering as you type', 'Category tags per command', 'Zero external libraries'],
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
