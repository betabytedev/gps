<!-- Sidebar -->
<!-- Sidebar for desktop -->

@php
use App\Http\Controllers\SidebarController;
$menuTree = SidebarController::getMenu();

$iconMap = [
    'dashboard'             => 'fa fa-dashboard',
    'master'                => 'fa fa-th-large',
    'company'               => 'fa fa-building',
    'add company'           => 'fa fa-plus-square',
    'edit company'          => 'fa fa-edit',
    'delete company'        => 'fa fa-trash',
    'list company'          => 'fa fa-list',
    'employees'             => 'fa fa-id-card',
    'list employees'        => 'fa fa-list',
    'add employee'          => 'fa fa-user-plus',
    'edit employee'         => 'fa fa-edit',
    'delete employee'       => 'fa fa-trash',
    'product category'      => 'fa fa-cubes',
    'add product category'  => 'fa fa-plus-square',
    'edit product category' => 'fa fa-edit',
    'delete product category'=> 'fa fa-trash',
    'list product category' => 'fa fa-list',
    'products'              => 'fa fa-cube',
    'add product'           => 'fa fa-plus-square',
    'edit product'          => 'fa fa-edit',
    'delete product'        => 'fa fa-trash',
    'list product'          => 'fa fa-list',
    'customers'             => 'fa fa-user',
    'add customer'          => 'fa fa-user-plus',
    'edit customer'         => 'fa fa-edit',
    'delete customer'       => 'fa fa-trash',
    'list customers'        => 'fa fa-list',
    'sim management'        => 'fa fa-credit-card',
    'add sim'               => 'fa fa-plus-square',
    'edit sim'              => 'fa fa-edit',
    'delete sim'            => 'fa fa-trash',
    'list sims'             => 'fa fa-list',
    'vehicles'              => 'fa fa-car',
    'add vehicle'           => 'fa fa-plus-square',
    'edit vehicle'          => 'fa fa-edit',
    'delete vehicle'        => 'fa fa-trash',
    'list vehicles'         => 'fa fa-list',
    'crm'                   => 'fa fa-handshake-o',
    'crm dashboard'         => 'fa fa-dashboard',
    'leads'                 => 'fa fa-lightbulb-o',
    'email templates'       => 'fa fa-envelope',
    'pipeline'              => 'fa fa-tasks',
    'accounts'              => 'fa fa-briefcase',
    'contacts'              => 'fa fa-address-book',
    'deals'                 => 'fa fa-handshake-o',
    'finance'               => 'fa fa-money',
    'purchase'              => 'fa fa-shopping-cart',
    'add purchase'          => 'fa fa-plus-square',
    'edit purchase'         => 'fa fa-edit',
    'delete purchase'       => 'fa fa-trash',
    'list purchase'         => 'fa fa-list',
    'generate purchase invoice' => 'fa fa-file-text',
    'sales'                 => 'fa fa-line-chart',
    'add sale'              => 'fa fa-plus-square',
    'edit sale'             => 'fa fa-edit',
    'delete sale'           => 'fa fa-trash',
    'list sale'             => 'fa fa-list',
    'generate sale invoice' => 'fa fa-file-text',
    'reports'               => 'fa fa-bar-chart',
    'item reports'          => 'fa fa-list-alt',
    'list reports'          => 'fa fa-list',
    'group master'          => 'fa fa-users',
    'add group'             => 'fa fa-plus-square',
    'edit group'            => 'fa fa-edit',
    'delete group'          => 'fa fa-trash',
    'list group'            => 'fa fa-list',
    'ledger master'         => 'fa fa-book',
    'add ledger'            => 'fa fa-plus-square',
    'edit ledger'           => 'fa fa-edit',
    'delete ledger'         => 'fa fa-trash',
    'list ledger'           => 'fa fa-list',
    'session master'        => 'fa fa-calendar',
    'add session'           => 'fa fa-plus-square',
    'edit session'          => 'fa fa-edit',
    'delete session'        => 'fa fa-trash',
    'list session'          => 'fa fa-list',
    'hr'                    => 'fa fa-user',
    'tickets '               => 'fa fa-ticket',
    'tickets generate'      => 'fa fa-ticket',
    'tickets generate'      => 'fa fa-ticket',
    'ticket resolution time' => 'fa fa-stopwatch',
    'salary dashboard'       => 'fa fa-money',
    'subscription plan'      => 'fa fa-gift',
    'leave'                 => 'fa fa-calendar',
    'permission'            => 'fa fa-key',
    'installation'          => 'fa fa-wrench',
    'operations'            => 'fa fa-cogs',
];

function renderSidebarTree($tree, $iconMap = [], $level = 0)
{
    foreach ($tree as $node) {
        $icon = $iconMap[strtolower($node['label'])] ?? 'fa-folder';
        $hasChildren = isset($node['children']) && count($node['children']) > 0;

        echo '<div class="menu-item level-' . $level . '">';

        if ($hasChildren) {
            // Dropdown parent
            echo '<a href="#" class="dropdown-toggle dash-drop" data-bs-toggle="custom-dropdown">';
            echo '<i class="fa ' . e($icon) . '"></i> ';
            echo '<span>' . e($node['label']) . '</span>';
            echo '</a>';

            // Submenu container
            echo '<div class="submenu">';

            // Only show link if parent also has a URL
            if (!empty($node['url'])) {
                echo '<a class="resp-drop" href="' . e(config('app.url') . $node['url']) . '">';
                echo '<i class="fa fa-angle-double-right"></i> ';
                echo '<span>' . e($node['label']) . '</span>';
                echo '</a>';
            }

            // Recursively render children
            renderSidebarTree($node['children'], $iconMap, $level + 1);

            echo '</div>'; // .submenu
        } else {
            // Regular link
            echo '<a class="resp-drop" href="' . e(config('app.url') . $node['url']) . '">';
            echo '<i class="fa ' . e($icon) . '"></i> ';
            echo '<span>' . e($node['label']) . '</span>';
            echo '</a>';
        }

        echo '</div>'; // .menu-item
    }
}
@endphp



 <nav class="col-md-2 d-none d-lg-block sidebar">
   {!! renderSidebarTree($menuTree, $iconMap) !!}
</nav>



{{-- ----  responsive ------  --}}
<!-- Offcanvas Sidebar for mobile -->
<div class="offcanvas offcanvas-start offcanvas-size text-white"   data-bs-backdrop="static"
    data-bs-keyboard="false"tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header">
        <div class="logo">
            <img src="{{ asset('public/front/assets/images/gpslogo.png') }}" class="logo">

        </div>
        <button type="button" class="btn-close " data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body resp-head">
        <div class="menu-cls">

        </div>
    {!! renderSidebarTree($menuTree, $iconMap) !!}
    </div>
</div>
