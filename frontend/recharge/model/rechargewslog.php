<?php

if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
class rechargewslog {
    private $IULA;

    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }

 public function insertRechargewsLog($request_id, $log)
    {
        try {
            $log = $log.'______';
            $this->IULA->query("INSERT INTO rechargews_log (request_id, log) VALUES ('$request_id', '$log')");
            return true;
        } catch (\Exception $e) {
            return true;
        }
    }
}
    