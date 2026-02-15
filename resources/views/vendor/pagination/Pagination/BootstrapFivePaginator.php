<?php 
namespace App\Pagination; 
use Illuminate\Pagination\Paginator; 
class BootstrapFivePaginator extends Paginator { 
    public static function useBootstrapFive() { 
        static::$defaultView = 'vendor.pagination.bootstrap-5'; 
        static::$defaultSimpleView = 'vendor.pagination.simple-bootstrap-5'; } }
