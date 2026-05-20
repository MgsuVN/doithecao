<?php

if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
class ApiV3Web2m {
    private $IULA;
    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }
    public function transferMomo($wallet_orders_ruttien, $token, $password)
    {
    $url = 'https://apiv3.web2m.com/TRANSFERAPIMOMO/'.$token.'/'. $wallet_orders_ruttien['account_num'].'/'.$password.'/'.$wallet_orders_ruttien['net_amount'].'/'.str_replace(' ', '', $wallet_orders_ruttien['description']).'';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Bỏ kiểm tra SSL
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    $result = json_decode($response, true);

    // Kiểm tra kết quả cURL và lỗi cURL
    if ($result && !$error) {
        if ($result['status'] == 200) {
            // Cập nhật thông tin cho trạng thái hoàn thành
            $this->IULA->update("wallet_orders_ruttien", [
                'status' => 'completed', 
                'message' => $result['msg'] ?? 'Chuyển tiền thành công',
                'client_note' => 'Đã chuyển tiền',
                'payment_trans_id' => isset($result['transId']) ? $result['transId'] : '',
                'updated_at' => gettime(),
                'log' => isset($result) ? json_encode($result) : ''
            ], " `id` = '".$wallet_orders_ruttien['id']."' ");

            if ($result['balance']) {
                // Cập nhật số dư trong bảng paygates
                $this->IULA->update("paygates", ['balance' => $result['balance']], "`code` = 'Momo'");
                require_once(__DIR__."/../../../frontend/telegram/helpers/telegramhelper.php");
                $teleHelp = new TelegramHelper($this->IULA);
                $content  = "Có giao dịch chuyển tiền MOMO APIV3.WEB2M\n";
                $content  .= "Số tiền: ".number_format($wallet_orders_ruttien['net_amount'])."\n";
                $content  .= "Nội dung: ".$wallet_orders_ruttien['description']."\n";
                $content  .= "Mã giao dịch[MOMO]: ".$result['transId']."\n";
                $content  .= "Mã giao dịch[WEB]: ".$wallet_orders_ruttien['order_code']."\n";
                $content  .= "Số tiền còn lại[MOMO]: ".number_format($result['balance'])."đ\n";
                $teleHelp->sendMessage($content);
            }
             return 1;
        } else {
            // Cập nhật thông tin cho trạng thái thất bại
            $this->IULA->update("wallet_orders_ruttien", [
                'status' => 'failed', 
                'message' => $result['msg'] ?? 'Chuyển tiền thất bại',
                'client_note' => 'Đang chuyển tiền',
                'payment_trans_id' => isset($result['transId']) ? $result['transId'] : '',
                'failed_pay' => $wallet_orders_ruttien['failed_pay'] + 1,  
                'updated_at' => gettime(),
                'log' => isset($result) ? json_encode($result) : $wallet_orders_ruttien['log']
            ], " `id` = '".$wallet_orders_ruttien['id']."' ");
            return $result['msg'] ?? 'Chuyển tiền thất bại';
        }
    } else {
        // Cập nhật thông tin cho trạng thái hold khi có lỗi cURL
        $this->IULA->update("wallet_orders_ruttien", [
            'status' => 'hold', 
            'message' => isset($error) ? $error : 'Lỗi cURL: admin check kỹ lại đơn này trước khi chuyển lại',
            'client_note' => 'Đang chuyển tiền',
            'payment_trans_id' => isset($result['transId']) ? $result['transId'] : '',
            'failed_pay' => $wallet_orders_ruttien['failed_pay'] + 1,  
            'updated_at' => gettime(),
            'log' => isset($result) ? json_encode($result) : $wallet_orders_ruttien['log']
        ], " `id` = '".$wallet_orders_ruttien['id']."' ");
        return isset($error) ? $error : 'Lỗi cURL: admin check kỹ lại đơn này trước khi chuyển lại';
    }
}
    public function getHistoryMomo($token)
    {
    $url = 'https://apiv3.web2m.com/historyapimomo/'.$token ;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Bỏ kiểm tra SSL
    $response = curl_exec($ch);
   	curl_close($ch);
    return json_decode($response, true);
    }
    public function balanceMomo($token)
    {
    $url = 'https://apiv3.web2m.com/apigetsodu/'.$token ;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Bỏ kiểm tra SSL
    $response = curl_exec($ch);
   	curl_close($ch);
    return json_decode($response, true);
    }
   
}
