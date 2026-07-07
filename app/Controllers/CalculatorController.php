<?php

namespace App\Controllers;

use App\Models\Partner;

class CalculatorController extends BaseController {
    /**
     * Render calculator page and pass active partners list
     */
    public function index() {
        $partners = Partner::getAllActive();
        $this->render('calculator', ['partners' => $partners]);
    }
}
