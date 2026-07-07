<?php

namespace App\Controllers;

use App\Models\Shipment;

class BookingController extends BaseController {
    /**
     * Render parcel booking form
     */
    public function index() {
        $this->render('book');
    }

    /**
     * Process booking form submission
     */
    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Retrieve inputs
            $sender_name = trim($_POST['sender_name'] ?? '');
            $sender_phone = trim($_POST['sender_phone'] ?? '');
            $sender_address = trim($_POST['sender_address'] ?? '');
            
            $receiver_name = trim($_POST['receiver_name'] ?? '');
            $receiver_phone = trim($_POST['receiver_phone'] ?? '');
            $receiver_address = trim($_POST['receiver_address'] ?? '');
            
            $weight = floatval($_POST['weight'] ?? 1.0);
            $length = floatval($_POST['length'] ?? 0);
            $width = floatval($_POST['width'] ?? 0);
            $height = floatval($_POST['height'] ?? 0);
            $speed = $_POST['speed'] ?? 'standard';
            $insurance = isset($_POST['insurance']) ? 1 : 0;

            // Recalculate totals on backend to prevent clients tampering
            $base_cost = round(150 + ($weight * 90));
            $insurance_cost = $insurance ? round($base_cost * 0.05) : 0;
            
            $speed_charge = 0;
            if ($speed === 'express') $speed_charge = 150;
            if ($speed === 'sameday') $speed_charge = 350;

            $subtotal = $base_cost + $insurance_cost + $speed_charge;
            $tax = round($subtotal * 0.16); // 16% GST
            $total_cost = $subtotal + $tax;

            // Generate unique Waybill key
            $tracking_id = 'MCS-' . rand(1000000, 9999999) . '-PK';

            // Insert into Database
            $shipment_data = [
                'tracking_id' => $tracking_id,
                'sender_name' => $sender_name,
                'sender_phone' => $sender_phone,
                'sender_address' => $sender_address,
                'receiver_name' => $receiver_name,
                'receiver_phone' => $receiver_phone,
                'receiver_address' => $receiver_address,
                'weight' => $weight,
                'length' => $length,
                'width' => $width,
                'height' => $height,
                'speed' => $speed,
                'insurance' => $insurance,
                'base_cost' => $base_cost,
                'tax' => $tax,
                'total_cost' => $total_cost,
                'current_location' => 'Karachi Hub Office' // Default initial hub
            ];

            $shipment_id = Shipment::create($shipment_data);

            if ($shipment_id) {
                // Redirect to success page with parameters
                header('Location: ' . BASE_URL . '/success?trackId=' . urlencode($tracking_id));
                exit();
            } else {
                header('Location: ' . BASE_URL . '/500');
                exit();
            }
        } else {
            // Not a POST call
            header('Location: ' . BASE_URL . '/book');
            exit();
        }
    }

    /**
     * Render success booking details page
     */
    public function success() {
        $trackId = isset($_GET['trackId']) ? trim($_GET['trackId']) : 'MCS-5829103-PK';
        $this->render('success', ['trackId' => $trackId]);
    }
}
