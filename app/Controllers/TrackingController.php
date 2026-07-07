<?php

namespace App\Controllers;

use App\Models\Shipment;

class TrackingController extends BaseController {
    /**
     * Display live tracking page and fetch waybill details if parameter is active
     */
    public function index() {
        $tracking_id = isset($_GET['id']) ? trim(strtoupper($_GET['id'])) : '';
        $shipment = null;
        $logs = [];

        if ($tracking_id) {
            $shipment = Shipment::getByTrackingId($tracking_id);
            if ($shipment) {
                $logs = Shipment::getLogs($shipment['id']);
            }
        }

        $this->render('track', [
            'tracking_id' => $tracking_id,
            'shipment' => $shipment,
            'logs' => $logs
        ]);
    }
}
