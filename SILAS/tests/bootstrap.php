<?php
define('BASEPATH', __DIR__ . '/../system/');
define('APPPATH', __DIR__ . '/../application/');
define('VIEWPATH', APPPATH . 'views/');
define('FCPATH', __DIR__ . '/../');
define('ENVIRONMENT', 'testing');

require_once FCPATH . 'vendor/autoload.php';

// Stub CI_Model & get_instance for isolated testing
if (!class_exists('CI_Model')) {
    class CI_Model {
        public $db;
        public function __construct() {}
    }
}

if (!function_exists('get_instance')) {
    function get_instance() {
        return new stdClass();
    }
}

// Helper & Model files for testing
require_once APPPATH . 'helpers/wa_helper.php';
require_once APPPATH . 'helpers/pdf_helper.php';
require_once APPPATH . 'models/Struktur_model.php';
require_once APPPATH . 'models/Admin_model.php';
require_once APPPATH . 'models/Pengguna_model.php';
require_once APPPATH . 'models/Lokasi_model.php';

