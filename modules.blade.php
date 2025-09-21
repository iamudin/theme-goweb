<?php
$config['template_asset'] = array(
	['Body Background','file','image/png,image/jpeg'],
	['Header Background','file','image/png,image/jpeg'],
	['Parralax Background','file','video/mp4']
);

$config['option'] = [
    'Nama Perusahaan' =>[['Nama','text'],['cinta perusahaan','text']],
    'Nama Pelengkap' =>[['Nama Lengkap','file','image/png,image/webp,image/jpeg,image/gif'],['cinta','textarea']],
];
use_module([
'kelurahan-desa'=>['status'=> 'active'],
'download'=>['status'=> true],
]);
 add_module([
            'position' => 1,
            'name' => 'docs',
            'title' => 'Dokumentasi',
            'description' => 'Menu Untuk Mengelola Dokumentasi',
            'parent' => false,
            'icon' => 'fa-newspaper-o',
            'route' => ['index','create','show','update','delete'],
            'datatable'=>[
                'custom_column' => false,
                'data_title' => 'Judul Berita',
            ],
            'form'=>[
                'unique_title' => true,
                'post_parent' => false,
                'thumbnail' => true,
                'editor' => true,
                'category' => true,
                'tag' => true,
                'looping_name'=>'Arsip',
                'looping_data' =>false,
                'custom_field' => array(
                    ['Tanggal Entry', 'datetime']
                ),
            ],
            'web'=>[
                'api' => true,
                'archive' => true,
                'index' => true,
                'detail' => false,
                'history' => true,
                'auto_query' => true,
                'sortable'=>true,
            ],
            'public' => true,
            'cache' => false,
            'active' => true,
]);
    
use_module([
'link-terkait' => ['active'=>true,'form'=>['category'=>true],'web'=>['sortable'=>true]],
'document' => ['web'=>['auto_query'=>true]],
]);