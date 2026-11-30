<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController
 *
 * Titik awal untuk seluruh controller SikasLia. Menyediakan akses
 * ke koneksi database melalui properti $this->db agar tidak perlu
 * memanggil db_connect() berulang kali di setiap method.
 */
abstract class BaseController extends Controller
{
    /**
     * Koneksi database yang dipakai bersama oleh seluruh controller.
     * Jangan menimpa properti ini pada subclass.
     */
    protected ConnectionInterface $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);
    }
}