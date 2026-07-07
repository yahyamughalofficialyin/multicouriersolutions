<?php

namespace App\Controllers;

use App\Models\Setting;

class BaseController {
    /**
     * Helper to render a page view wrapped with header and footer templates
     */
    protected function render($view, $data = []) {
        // Extract parameters to local variables inside the view scope
        extract($data);
        
        // Retrieve global configuration settings dynamically
        $site_name = Setting::get('site_name', 'Multi Courier Solutions');
        $support_phone = Setting::get('support_phone', '+92 21 111 222 333');
        $api_phone = Setting::get('api_phone', '+92 21 111 222 444');
        $support_email = Setting::get('support_email', 'support@multicourier.com');
        $sales_email = Setting::get('sales_email', 'sales@multicourier.com');
        $office_address = Setting::get('address', 'Suite 402, 4th Floor, Horizon Plaza, Shahrah-e-Faisal, Karachi, Pakistan.');

        // Load files
        require_once __DIR__ . '/../Views/layouts/header.php';
        require_once __DIR__ . '/../Views/' . $view . '.php';
        require_once __DIR__ . '/../Views/layouts/footer.php';
    }
}
