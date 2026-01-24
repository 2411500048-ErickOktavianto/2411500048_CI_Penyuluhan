<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


// data ortu
$route['ortu'] = 'ortu_controller/index';
$route['ortu/tambah'] = 'ortu_controller/tambah_ortu';
$route['ortu/hapus/(:num)'] = 'ortu_controller/hapus_ortu/$1';
$route['ortu/ubah/(:num)'] = 'ortu_controller/ubah_ortu/$1';

// data anak
$route['anak'] = 'Anak_controller/index';
$route['anak/tambah'] = 'Anak_controller/tambah_anak';
$route['anak/hapus/(:num)'] = 'Anak_controller/hapus_anak/$1';
$route['anak/ubah/(:num)'] = 'Anak_controller/ubah_anak/$1';    


// data kunjungan
$route['kunjungan'] = 'Kunjungan_controller/index';
$route['kunjungan/tambah'] = 'Kunjungan_controller/tambah_kunjungan';
$route['kunjungan/hapus/(:num)'] = 'Kunjungan_controller/hapus_kunjungan/$1';
$route['kunjungan/ubah/(:num)'] = 'Kunjungan_controller/ubah_kunjungan/$1';

// data pengukuran
$route['pengukuran'] = 'Pengukuran_controller/index';
$route['pengukuran/tambah'] = 'Pengukuran_controller/tambah_pengukuran';
$route['pengukuran/hapus/(:num)'] = 'Pengukuran_controller/hapus_pengukuran/$1';
$route['pengukuran/ubah/(:num)'] = 'Pengukuran_controller/ubah_pengukuran/$1';

// laporan kunjungan
$route['laporan/kunjungan'] = 'Laporan_kunjungan/index';
$route['laporan/kunjungan/cetak'] = 'Laporan_kunjungan/cetak';

// laporan PENGUKURAN
$route['laporan/pengukuran'] = 'Laporan_pengukuran/index';
$route['laporan/pengukuran/cetak'] = 'Laporan_pengukuran/cetak';