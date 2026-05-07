<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/ramadhan-activity', 'AmaliahController::amaliah');
$routes->get('/ramadhan-activity/(:any)', 'AmaliahController::index/$1');
$routes->get('/siswa/detail/(:num)', 'AmaliahController::detail/$1');
$routes->get('siswa/amaliah/form/(:segment)/(:any)', 'AmaliahController::form/$1/$2');
$routes->post('siswa/amaliah/save', 'AmaliahController::save');
// $routes->get('siswa/ramadhan-dates/(:num)', 'AmaliahController::dates/$1');
// $routes->post('siswa/amaliah/store', 'AmaliahController::store');

$routes->get('/login', 'Auth::index');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');
$routes->post('profile/update-password', 'Admin\Profile::updatePassword');

$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('profile', 'Admin\Profile::index');
    $routes->post('profile/save', 'Admin\Profile::save');
    $routes->get('profile/edit', 'Admin\Profile::edit');
    $routes->post('profile/update', 'Admin\Profile::update');
    $routes->get('branch', 'Admin\Branch::index');
    $routes->get('branch/data', 'Admin\Branch::data');
    $routes->post('branch/save', 'Admin\Branch::save');
    $routes->post('branch/edit', 'Admin\Branch::filter');
    $routes->post('branch/update', 'Admin\Branch::update');
    $routes->post('branch/hapus', 'Admin\Branch::hapus');
    $routes->get('guru', 'Admin\Guru::index');
    $routes->get('guru/data', 'Admin\Guru::data');
    $routes->post('guru/save', 'Admin\Guru::store');
    $routes->post('guru/edit', 'Admin\Guru::edit');
    $routes->post('guru/update', 'Admin\Guru::update');
    $routes->post('guru/hapus', 'Admin\Guru::hapus');
    $routes->get('kelas', 'Admin\Kelas::index');
    $routes->get('kelas/data', 'Admin\Kelas::data');
    $routes->post('kelas/save', 'Admin\Kelas::store');
    $routes->post('kelas/edit', 'Admin\Kelas::filter');
    $routes->post('kelas/update', 'Admin\Kelas::update');
    $routes->post('kelas/hapus', 'Admin\Kelas::hapus');
    $routes->post('kelas/bybranch', 'Admin\Kelas::Bybranch');
    $routes->get('role', 'Admin\Role::index');
    $routes->get('role/data', 'Admin\Role::data');
    $routes->post('role/save', 'Admin\Role::save');
    $routes->post('role/edit', 'Admin\Role::filter');
    $routes->post('role/update', 'Admin\Role::update');
    $routes->post('role/hapus', 'Admin\Role::hapus');
    $routes->get('admin', 'Admin\Admin::index');
    $routes->get('admin/data', 'Admin\Admin::data');
    $routes->post('admin/save', 'Admin\Admin::save');
    $routes->post('admin/edit', 'Admin\Admin::filter');
    $routes->post('admin/update', 'Admin\Admin::update');
    $routes->post('admin/hapus', 'Admin\Admin::hapus');
    $routes->post('admin/changepassword', 'Admin\\Admin::changepassword');
        $routes->get('school-admin', 'Admin\\SchoolAdmin::index');
        $routes->get('school-admin/data', 'Admin\\SchoolAdmin::data');
        $routes->post('school-admin/save', 'Admin\\SchoolAdmin::save');
        $routes->post('school-admin/edit', 'Admin\\SchoolAdmin::filter');
        $routes->post('school-admin/update', 'Admin\\SchoolAdmin::update');
        $routes->post('school-admin/hapus', 'Admin\\SchoolAdmin::hapus');
        $routes->post('school-admin/changepassword', 'Admin\\SchoolAdmin::changepassword');
    $routes->get('siswa', 'Admin\Siswa::index');
    $routes->get('siswa/data', 'Admin\Siswa::data');
    $routes->post('siswa/save', 'Admin\Siswa::store');
    $routes->post('siswa/edit', 'Admin\Siswa::edit');
    $routes->post('siswa/getbranch', 'Admin\Siswa::getbranch');
    $routes->post('siswa/update', 'Admin\Siswa::update');
    $routes->post('siswa/hapus', 'Admin\Siswa::hapus');
    $routes->get('kalender-ramadhan', 'Admin\Kalender::index');
    $routes->get('kalender-ramadhan/data', 'Admin\Kalender::data');
    $routes->post('kalender-ramadhan/save', 'Admin\Kalender::save');
    $routes->post('kalender-ramadhan/set-active', 'Admin\Kalender::setActive');
    $routes->post('kalender-ramadhan/hapus', 'Admin\Kalender::hapus');
    $routes->get('laporan', 'Admin\Laporan::index');
    $routes->get('laporan/export', 'Admin\Laporan::export');
    $routes->get('laporan-baru', 'Admin\LaporanNew::index');
    $routes->get('laporan-baru/export', 'Admin\LaporanNew::export');

});

$routes->group('guru', ['filter' => 'auth:guru'], function($routes) {
    $routes->get('dashboard', 'Guru\Dashboard::index');
    $routes->get('profile', 'Admin\Profile::index');
    $routes->post('profile/save', 'Admin\Profile::save');
    $routes->get('profile/edit', 'Admin\Profile::edit');
    $routes->post('profile/update', 'Admin\Profile::update');
    $routes->get('laporan', 'Guru\Laporan::index');
    $routes->get('laporan/data', 'Guru\Laporan::data');
    $routes->get('laporan/export', 'Guru\Laporan::export');
    $routes->get('laporan/detail/(:num)', 'Guru\Laporan::detail/$1');
    
    // Student management for teachers
    $routes->get('siswa', 'Guru\Siswa::index');
    $routes->get('siswa/create', 'Guru\Siswa::create');
    $routes->post('siswa/store', 'Guru\Siswa::store');
    $routes->get('siswa/edit/(:num)', 'Guru\Siswa::edit/$1');
    $routes->post('siswa/update/(:num)', 'Guru\Siswa::update/$1');
    $routes->post('siswa/delete/(:num)', 'Guru\Siswa::delete/$1');
});

$routes->get('unauthorized', 'Auth::unauth');
$routes->get('debug/check-data', 'Debug::checkData');
$routes->get('debug/amaliah-data', 'DebugAmaliah::checkAmaliahData');
$routes->get('fix-data/migrate-to-active-year', 'FixData::migrateAmaliahsToActiveYear');
$routes->get('test-role', 'TestRole::index');
$routes->get('debug-auth', 'DebugAuth::index');
$routes->get('debug-guru', 'DebugGuru::index');
$routes->get('debug-siswa', 'DebugSiswa::index');
$routes->get('test-edit-siswa', 'TestEditSiswa::index');
$routes->get('debug-update-siswa', 'DebugUpdateSiswa::index');
$routes->post('debug-update-process', 'DebugUpdateProcess::index');
$routes->get('debug-kelas', 'DebugKelas::index');
$routes->get('debug-amaliah-monitoring', 'DebugAmaliahMonitoring::index');
$routes->get('amaliah-form-builder', 'Admin\AmaliahFormBuilder::index');
$routes->post('amaliah-form-builder/save-element', 'Admin\AmaliahFormBuilder::saveElement');
$routes->post('amaliah-form-builder/update-order', 'Admin\AmaliahFormBuilder::updateOrder');
$routes->post('amaliah-form-builder/delete-element/(:num)', 'Admin\AmaliahFormBuilder::deleteElement/$1');
$routes->get('amaliah-form-builder/get-elements', 'Admin\AmaliahFormBuilder::getElements');

$routes->group('school-admin', ['filter' => 'auth:school_admin'], function($routes) {
    $routes->get('dashboard', 'SchoolAdmin\Dashboard::index');
    $routes->get('profile', 'SchoolAdmin\Dashboard::profile');
    $routes->post('profile/update', 'SchoolAdmin\Dashboard::updateProfile');
    
    // Guru management
    $routes->get('guru', 'SchoolAdmin\Guru::index');
    $routes->get('guru/data', 'SchoolAdmin\Guru::data');
    $routes->get('guru/count', 'SchoolAdmin\Guru::count');
    $routes->post('guru/save', 'SchoolAdmin\Guru::save');
    $routes->post('guru/edit', 'SchoolAdmin\Guru::edit');
    $routes->post('guru/update', 'SchoolAdmin\Guru::update');
    $routes->post('guru/hapus', 'SchoolAdmin\Guru::hapus');
    
    // Siswa management
    $routes->get('siswa', 'SchoolAdmin\Siswa::index');
    $routes->get('siswa/data', 'SchoolAdmin\Siswa::data');
    $routes->get('siswa/count', 'SchoolAdmin\Siswa::count');
    $routes->post('siswa/save', 'SchoolAdmin\Siswa::save');
    $routes->post('siswa/edit', 'SchoolAdmin\Siswa::edit');
    $routes->post('siswa/update', 'SchoolAdmin\Siswa::update');
    $routes->post('siswa/hapus', 'SchoolAdmin\Siswa::hapus');
    
    // Kelas management
    $routes->get('kelas', 'SchoolAdmin\Kelas::index');
    $routes->get('kelas/data', 'SchoolAdmin\Kelas::data');
    $routes->get('kelas/count', 'SchoolAdmin\Kelas::count');
    $routes->post('kelas/save', 'SchoolAdmin\Kelas::save');
    $routes->post('kelas/edit', 'SchoolAdmin\Kelas::edit');
    $routes->post('kelas/update', 'SchoolAdmin\Kelas::update');
    $routes->post('kelas/hapus', 'SchoolAdmin\Kelas::hapus');
    
    // Amaliah Monitoring
    $routes->get('amaliah-monitoring', 'SchoolAdmin\AmaliahMonitoring::index');
    $routes->get('amaliah-monitoring/data', 'SchoolAdmin\AmaliahMonitoring::data');
    $routes->get('amaliah-monitoring/detail/(:num)', 'SchoolAdmin\AmaliahMonitoring::detail/$1');
    $routes->get('amaliah-monitoring/count', 'SchoolAdmin\AmaliahMonitoring::count');
});

