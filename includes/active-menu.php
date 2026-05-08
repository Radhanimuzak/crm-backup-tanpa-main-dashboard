<?php
$activeMenu = [
    'main' => '',
    'user_parent' => '',
    'user' => '',
    'division' => '',
    'unit' => '',
    'role' => '',
    'role_pms' => '',
    'sale_parent' => '',
    'product' => '',
    'lead' => '',
    'task' => '',
    'opportunity' => '',
    'quote' => '',
    'customer' => '',
    'cs_parent' => '',
    'workOrder' => '',
    'at_parent' => '',
    'auditTrail' => '',
    'settings' => ''
];

switch (CURRENT_PAGE) {
    case 'main':
        $activeMenu[CURRENT_PAGE] = 'active';
        break;
    case 'user':
        $activeMenu['user_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'division':
        $activeMenu['user_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'unit':
        $activeMenu['user_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'role':
        $activeMenu['user_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'role_pms':
        $activeMenu['user_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'sale':
        $activeMenu['sale_parent'] = 'active'; // parent menu open
        break;
    case 'product':
        $activeMenu['sale_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'lead':
        $activeMenu['sale_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'task':
        $activeMenu['sale_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'opportunity':
        $activeMenu['sale_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'quote':
        $activeMenu['sale_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'customer':
        $activeMenu['sale_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'cs':
        $activeMenu['cs_parent'] = 'active'; // parent menu open
        break;
    case 'workOrder':
        $activeMenu['cs_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'at':
        $activeMenu['at_parent'] = 'active'; // parent menu open
        break;
    case 'auditTrail':
        $activeMenu['at_parent'] = 'active'; // parent menu open
        $activeMenu[CURRENT_PAGE] = 'active'; // current submenu
        break;
    case 'settings':
        $activeMenu['settings'] = 'active';
        break;
    default:
        break;
}
?>