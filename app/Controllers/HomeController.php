<?php

namespace App\Controllers;

class HomeController extends BaseController {
    public function index() {
        $this->render('home');
    }

    public function about() {
        $this->render('about');
    }

    public function services() {
        $this->render('services');
    }

    public function partners() {
        $this->render('partners');
    }

    public function network() {
        $this->render('network');
    }

    public function corporate() {
        $this->render('corporate');
    }

    public function pricing() {
        $this->render('pricing');
    }

    public function mobileApp() {
        $this->render('mobile-app');
    }

    public function err404() {
        $this->render('404');
    }

    public function err500() {
        $this->render('500');
    }

    public function offline() {
        $this->render('offline');
    }
}
