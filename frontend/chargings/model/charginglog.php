<?php

if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
class charginglog {
    private $IULA;

    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }

    public function insertLog($charging_id, $charging_log, $charging_log_cot)
    {
        try {
        $charging_log = $charging_log.'______';
        $this->IULA->query("UPDATE chargings_log SET $charging_log_cot = CONCAT(IFNULL($charging_log_cot, ''), ' ', '$charging_log') WHERE charging_id = '$charging_id';");
          return true;
        } catch (\Exception $e) {
            return true;
        }
    }
    
}