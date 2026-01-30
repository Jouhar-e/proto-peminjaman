<?php
$menu = [

    'dashboard' => [
        'icon'  => 'speedometer2',
        'label' => 'Dashboard',
        'link'  => './'
    ],

    'master' => [
        'label' => 'Master Data',
        'icon'  => 'database',
        'children' => [
            'users' => [
                'icon'  => 'person-badge',
                'label' => 'User',
                'link'  => '?f=users&m=select'
            ],
            'category' => [
                'icon'  => 'tag',
                'label' => 'Kategori',
                'link'  => '?f=category&m=select'
            ],
            'item' => [
                'icon'  => 'box',
                'label' => 'Item',
                'link'  => '?f=item&m=select'
            ],
            'admin' => [
                'icon'  => 'person-circle',
                'label' => 'Profile',
                'link'  => '?f=admin&m=profile'
            ],
        ]
    ],

    'loans' => [
        'icon'  => 'clipboard-check',
        'label' => 'Peminjaman',
        'link'  => '?f=loads&m=select'
    ],

];
?>

<!-- Sidebar -->
<div class="col-lg-2 col-md-3 sidebar" id="sidebar">
    <div class="sidebar-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Gurita</h4>
        <button type="button" class="btn btn-close btn-close-white d-lg-none" id="closeSidebar"></button>
    </div>

    <div class="py-4">
        <ul class="nav flex-column">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'dashboard') ? 'active' : ''; ?>" href="./">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>

            <!-- Master Data -->
            <?php foreach ($menu['master']['children'] as $key => $item): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($page == $key) ? 'active' : ''; ?>" href="<?= $item['link']; ?>">
                        <i class="bi bi-<?= $item['icon']; ?>"></i> <?= $item['label']; ?>
                    </a>
                </li>
            <?php endforeach; ?>

            <!-- Menu Lain -->
            <?php foreach (['loans'] as $key): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($page == $key) ? 'active' : ''; ?>" href="<?= $menu[$key]['link']; ?>">
                        <i class="bi bi-<?= $menu[$key]['icon']; ?>"></i> <?= $menu[$key]['label']; ?>
                    </a>
                </li>
            <?php endforeach; ?>

        </ul>
    </div>
</div>