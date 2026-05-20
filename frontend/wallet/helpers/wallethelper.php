<?php

if (!defined('IN_SITE')) {
    die('The Request Not Found');
}

class WalletHelper
{
    private $IULA;
    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }  

    // CỘNG TIỀN
    public function AddCredits($user_id, $amount, $message, $order_code, $fees, $type)
    {
        $checklsadd = $this->IULA->num_rows(" SELECT * FROM `wallet_history` WHERE `order_code` = '$order_code' ");
        if($checklsadd)
        {
            return false;  
        }
     
        $check_money_realtime =  getUser($user_id, 'money');
        $this->IULA->insert("wallet_history", array(
            'user_id' => $user_id ,
            'order_code' => $order_code,
            'sotientruoc' => $check_money_realtime,
            'sotienthaydoi' => $amount,
            'sotiensau' => $check_money_realtime + $amount,
            'fees' => $fees ,
            'message' => $message ,
            'type' => $type,
            'type_money' => '+' ,
            'ip'      => myip(),
        ));
        $isUpdate = $this->IULA->cong("users", "money", $amount, " `id` = '$user_id' ");
        if ($isUpdate) {
            $this->IULA->cong("users", "total_money", $amount, " `id` = '$user_id' ");
            return true;
        }
        return false;
    }

    public function RemoveCredits($user_id, $amount, $message, $order_code, $fees, $type)
    {
        $check_money_realtime =  getUser($user_id, 'money');
        if($check_money_realtime < $amount)
        {
            return false;
        }
        $this->IULA->insert("wallet_history", array(
            'user_id' => $user_id ,
            'order_code' => $order_code,
            'sotientruoc' => $check_money_realtime,
            'sotienthaydoi' => $amount,
            'sotiensau' => $check_money_realtime - $amount,
            'fees' => $fees ,
            'message' => $message ,
            'type' => $type,
            'type_money' => '-' ,
            'ip'      => myip(),
        ));
        $isUpdate = $this->IULA->tru("users", "money", $amount, " `id` = '$user_id' ");
        if ($isUpdate) {
            return true;
        }
        return false;
    }

    public function RefundCredits($user_id, $amount, $message, $order_code, $fees, $type)
    {
        $check_money_realtime =  getUser($user_id, 'money');
        $checklshoan = $this->IULA->num_rows(" SELECT * FROM `wallet_history` WHERE `order_code` = 'Refund_".$order_code."' ");
        if($checklshoan)
        {
            return false;  
        }
    
        $this->IULA->insert("wallet_history", array(
            'user_id' => $user_id ,
            'order_code' => 'Refund_'.$order_code,
            'sotientruoc' => $check_money_realtime,
            'sotienthaydoi' => $amount,
            'sotiensau' => $check_money_realtime + $amount,
            'fees' => $fees ,
            'message' => $message ,
            'type' => $type,
            'type_money' => '+' ,
            'ip'      => myip(),
        ));
        $isUpdate = $this->IULA->cong("users", "money", $amount, " `id` = '$user_id' ");
        if ($isUpdate) {
            return true;
        }
        return false;
    }
    
    public function TransferCredits($user_id, $user_id_nhan, $amount, $message, $order_code, $fees, $type = 'transfer')
    {
        $check_money_realtime =  getUser($user_id, 'money');
        // KIỂM TRA TIỀN NGƯỜI CHUYỂN CÓ ĐỦ KHÔNG
        if($check_money_realtime < $amount)
        {
            return false;   
        }
        // KIỂM TRA ĐÃ CHUYỂN TIỀN NGƯỜI NHẬN TRƯỚC ĐÓ CHƯA
        $checklscong = $this->IULA->num_rows(" SELECT * FROM `wallet_history` WHERE `order_code` = '".$order_code."' AND `user_id_nhan` = '".$user_id_nhan."' ");
        if($checklscong)
        {
            return false;  
        }
        // GHI LOG NGƯỜI CHUYỂN TIỀN
        $this->IULA->insert("wallet_history", array(
            'user_id' => $user_id ,
            'user_id_chuyen' => $user_id,
            'user_id_nhan' => $user_id_nhan ,
            'order_code' =>  $order_code,
            'sotientruoc' => $check_money_realtime,
            'sotienthaydoi' => $amount + $fees,
            'sotiensau' =>  $check_money_realtime - ($amount + $fees),
            'fees' => $fees,
            'message' => $message ,
            'type' => $type,
            'type_money' => '-' ,
            'ip'      => myip(),
        ));
        // GHI LOG NGƯỜI NHẬN
        $this->IULA->insert("wallet_history", array(
            'user_id' => $user_id_nhan ,
            'user_id_chuyen' => $user_id,
            'user_id_nhan' => $user_id_nhan ,
            'order_code' => 'NHANTIEN_'.$order_code,
            'sotientruoc' => getUser($user_id_nhan, 'money'),
            'sotienthaydoi' => $amount,
            'sotiensau' =>  getUser($user_id_nhan, 'money') + $amount,
            'fees' => 0,
            'message' => $message,
            'type' => $type,
            'type_money' => '+' ,
            'ip'      => myip(),
        ));
        $isUpdate = $this->IULA->tru("users", "money", $amount + $fees, " `id` = '$user_id' ");
        if ($isUpdate) 
        {
            $isUpdate2 = $this->IULA->cong("users", "money", $amount, " `id` = '$user_id_nhan' ");
            if($isUpdate2) 
            {
                return true;
            }
        }
        return false;
    }
}