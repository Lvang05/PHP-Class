<?php
if(session()->get('roleID') !=1 && session()->get('roleID') !=2)
{
    session()->setFlashdata('message', 'Admin and promoters only. You need an account talk to Brady');
    header('Location: ' . base_url('login'));
    exit();
}

?>


<aside class="admin-sidebar">
    <a href="<?= base_url() ?>" class="brand admin-brand">
        <span class="brand-mark">↗</span>
        <span>FOX CITIES <strong>RUN FEST.</strong></span>
    </a>
    <div class="sidebar-label">WORKSPACE</div>
    <a class="sidebar-link <?= url_is('admin') ? 'selected' : ''?>" href="<?= base_url('admin') ?>"><span>▦</span> Dashboard</a>
    <a class="sidebar-link <?= url_is('admin/marathon') ? 'selected' : ''?>" href="<?= base_url('admin/marathon') ?>"><span>♙</span>Manage Marathons</a>
    <a class="sidebar-link <?= url_is('admin/marathon/add') ? 'selected' : ''?>" href="<?= base_url('admin/marathon/add') ?>"><span>◉</span>Add Marathon</a>
    <a class="sidebar-link <?= url_is('admin/runners') ? 'selected' : ''?>" href="<?= base_url('admin/runners') ?>"><span>◉</span>Manage Runners</a>
    <a class="sidebar-link <?= url_is('admin/registration') ? 'selected' : ''?>" href="<?= base_url('admin/registration') ?>"><span>◉</span>Registration Form</a>
    <div class="sidebar-bottom"><span class="demo-label"><span class="pulse-dot"></span><?= esc(session()->get('memberName'))?></span>
        <a href="<?= base_url('logout') ?>" class="logout-link">LOG OUT</a>
        <a href="/marathon/public/">↗ &nbsp; View public site</a>
    </div>
</aside>