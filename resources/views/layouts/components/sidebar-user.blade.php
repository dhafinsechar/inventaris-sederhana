@php
$userMenus = [
    (object) ["title" => "Dashboard", "path" => 'user/dashboard', "icon" => "fas fa-th"],
    (object) ["title" => "Pinjam Barang", "path" => 'user/loans/products', "icon" => "fas fa-plus-circle"],
];
@endphp

@include('layouts.components.sidebar-layout', ['menus' => $userMenus])
