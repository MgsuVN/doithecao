<?php

if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
class ApiWeb2m {
    private $IULA;
    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }
    public function historyVcb($password, $AccountNumber, $Token)
    {
    $url = 'https://api.web2m.com/historyapivcbv3/'.$password.'/'.$AccountNumber.'/'.$Token.'' ;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Bỏ kiểm tra SSL
    $response = curl_exec($ch);
   	curl_close($ch);
    return json_decode($response, true);
    }
    public function historyMb($password, $AccountNumber, $Token)
    {
    $url = 'https://api.web2m.com/historyapimbnotiv3/'.$password.'/'.$AccountNumber.'/'.$Token.'' ;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Bỏ kiểm tra SSL
    $response = curl_exec($ch);
   	curl_close($ch);
    return json_decode($response, true);
    }
    
    public function transferMomo($wallet_orders_ruttien, $token, $password)
    {
     	$dataPost = array(
		"token"			=> $token,
	    "phone"			=> $wallet_orders_ruttien['account_num'],
	    "amount"			=> $wallet_orders_ruttien['net_amount'],
	    "comment"			=> $wallet_orders_ruttien['description'],  
	    "password"			=> $password 
    );
	$curl = curl_init();
	curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://api.web2m.com/api/v3/service/momo/transfer',
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_ENCODING => '',
	CURLOPT_MAXREDIRS => 10,
	CURLOPT_TIMEOUT => 0,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	CURLOPT_CUSTOMREQUEST => 'POST',
	CURLOPT_POSTFIELDS => json_encode($dataPost),
	CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
	));
    $response = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);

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
                $content  = "Có giao dịch chuyển tiền MOMO WEB2M\n";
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
    $url = 'https://api.web2m.com/historyapimomo/'.$token ;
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
    $url = 'https://api.web2m.com/apigetsodu/'.$token ;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Bỏ kiểm tra SSL
    $response = curl_exec($ch);
   	curl_close($ch);
    return json_decode($response, true);
    }
   
}
