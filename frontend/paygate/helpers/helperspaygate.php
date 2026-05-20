<?php

if (!defined('IN_SITE')) {
    die('The Request Not Found');
}


class InvoiceHelper
{
    private $IULA;
    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }  
    public function validateInvoice($amount, $paygate, $user, $type = "p")
    {
    $group = $user['nhom_ck'];
    $type_daily_limit = $type . "_daily_limit";
    $type_min = $type . "_min";
    $type_max = $type . "_max";
    $amount = floatval($amount);

    $dailyResult = $this->IULA->get_row("SELECT SUM(`sotienthaydoi`) FROM `wallet_history` WHERE `user_id` = '".$user['id']."' AND `type` = '".$this->convertPaymentType($type)."' AND `created_at` >= DATE(NOW()) AND `created_at` < DATE(NOW()) + INTERVAL 1 DAY")['SUM(`sotienthaydoi`)'];
    $daily = floatval($dailyResult);

    $minJson = json_decode($paygate[$type_min]  ??  '', true);
    $maxJson = json_decode($paygate[$type_max]  ?? '', true);
    $dailyLimitJson = json_decode($paygate[$type_daily_limit]  ?? '', true);
    if (isset($minJson[$group]) && strlen($minJson[$group]) != 0 &&  $amount < floatval(str_replace([',', '.'], '', $minJson[$group]))) {
        return "amount_" . $type . "_minimum";
    }
    if (isset($maxJson[$group]) && strlen($maxJson[$group])  != 0 && floatval(str_replace([',', '.'], '', $maxJson[$group])) < $amount) {
        return "amount_" . $type . "_maximum";
    }
    $now = $daily + $amount;
    if (isset($dailyLimitJson[$group]) && strlen($dailyLimitJson[$group])  != 0 && floatval($dailyLimitJson[$group]) < $now) {
        return "amount_" . $type . "_above_daily_total";
    }
    $allowGroups = json_decode($paygate['allow_groups']);
    if (!is_array($allowGroups) || !in_array($group, $allowGroups))
    {
    return "fail_" . $type . "_allow_groups";
     }
      if($paygate['status'] !=  1) 
       { 
       return "status_" . $type . "_off";    
       }  
        return "validated";
    }
    
    public function validateAllow_groups($paygate, $user, $type = "p")
    {
    $group = $user['nhom_ck'];
    $allowGroups = json_decode($paygate['allow_groups']  ?? '');
    if (!is_array($allowGroups) || !in_array($group, $allowGroups))
    {
    return "fail_" . $type . "_allow_groups";
    }
      if($paygate['status'] !=  1) 
       { 
       return "status_" . $type . "_off";    
       }  
        return "validated";
    }
    
   public function paygateFees($amount, $paygate, $user, $type = "p")
   {
    $group = $user['nhom_ck'];
    $type_fixed_fee = $type . "_fixed_fees";
    $type_percent_fee = $type . "_percent_fees";
    $type_nofees = $type . "_nofees";
    $amount = floatval($amount);

    $fixedFeeJson = json_decode($paygate[$type_fixed_fee] ?? '', true);
    $percentFeeJson = json_decode($paygate[$type_percent_fee] ?? '', true);
    $nofeesJson = json_decode($paygate[$type_nofees] ?? '', true);

    $fixed_fee = floatval($fixedFeeJson[$group]  ?? 0);
    $percent_fee = floatval($percentFeeJson[$group]  ?? 0);

    if (isset($nofeesJson[$group]) && $nofeesJson[$group] && floatval(str_replace([',', '.'], '', $nofeesJson[$group])) <= $amount) {
        $percent_fee = 0;
        $fixed_fee = 0;
    }
    $fee = $amount * $percent_fee / 100 + $fixed_fee;
    return floatval($fee);
}


   public function convertPaymentType($type = "p")
    {
        switch ($type) {
            case "t":
                $let = "transfer";
                break;
            case "d":
                $let = "deposit";
                break;
            case "w":
                $let = "withdraw";
                break;
                case "c":
                $let = "charging";
                break;
            default:
                $let = "withdraw";
                return $let;
        }
    }
 
}

?>