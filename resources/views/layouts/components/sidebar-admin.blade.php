@php
$adminMenus = [
    (object) ["title" => "Dashboard", "path" => "/", "icon" => "fas fa-th"],
    (object) ["title" => "Kategori", "path" => "categories", "icon" => "fas fa-tags"],
    (object) ["title" => "Produk/Barang", "path" => "products", "icon" => "fas fa-box"],
    (object) ["title" => "User", "path" => "users", "icon" => "fas fa-users"],
    (object) ["title" => "Peminjaman Barang", "path" => "admin/loans", "icon" => "fas fa-exchange-alt"],
];


@endphp

@include('layouts.components.sidebar-layout', ['menus' => $adminMenus])
