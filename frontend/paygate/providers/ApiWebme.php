<?php

if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
class ApiWebme {
    private $IULA;
    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }
    public function transferWebme($wallet_orders_ruttien, $token)
    {
	$dataPost = array(
		'api_key'			=> $token,
		'currency_code'		=> 'VND', // loại tiền tệ
		'bank_code'		=> $wallet_orders_ruttien['paygate_code'],
		'receive_account_number'			=>  $wallet_orders_ruttien['account_num'],
		'receive_account_name'			=> $wallet_orders_ruttien['account_name'],
		'amount'		=> $wallet_orders_ruttien['net_amount'],
		'description'			=> $wallet_orders_ruttien['description']
    );
	$curl = curl_init();
	curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://'.$_ENV['LINK_API_RUTTIEN'].'/api/client/withdraw',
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
        if ($result['status'] == 1) {
            // Cập nhật thông tin cho trạng thái hoàn thành
            $this->IULA->update("wallet_orders_ruttien", [
                'status' => 'processing', 
                'message'   => check_status_ApiWebme($result['status'], $result['message'] ??  'Lỗi không xác định'), 
                'client_note' => 'Đang chuyển tiền',
                'payment_trans_id' => isset($result['data']['order_code']) ? $result['data']['order_code'] : '',
                'updated_at' => gettime(),
                'log' => isset($result) ? json_encode($result) : ''
            ], " `id` = '".$wallet_orders_ruttien['id']."' ");

            if ($result['balance']) {
                // Cập nhật số dư trong bảng paygates
                $this->IULA->update("paygates", ['balance' => $result['balance']], "`code` = 'Momo'");
            }
        return 1;
        } else {
            // Cập nhật thông tin cho trạng thái thất bại
            $this->IULA->update("wallet_orders_ruttien", [
                'status' => 'failed', 
                'message'   => check_status_ApiWebme($result['status'], $result['message'] ??  'Lỗi không xác định'), 
                'client_note' => 'Đang chuyển tiền',
                'payment_trans_id' => isset($result['data']['order_code']) ? $result['data']['order_code'] : '',
                'failed_pay' => $wallet_orders_ruttien['failed_pay'] + 1,  
                'updated_at' => gettime(),
                'log' => isset($result) ? json_encode($result) : $wallet_orders_ruttien['log']
            ], " `id` = '".$wallet_orders_ruttien['id']."' ");
       return check_status_ApiWebme($result['status'], $result['message'] ??  'Lỗi không xác định');
        }
    } else {
        // Cập nhật thông tin cho trạng thái hold khi có lỗi cURL
        $this->IULA->update("wallet_orders_ruttien", [
            'status' => 'hold', 
            'message' => isset($error) ? $error : 'Lỗi cURL: admin check kỹ lại đơn này trước khi chuyển lại',
            'client_note' => 'Đang chuyển tiền',
            'payment_trans_id' => isset($result['data']['order_code']) ? $result['data']['order_code'] : '',
            'failed_pay' => $wallet_orders_ruttien['failed_pay'] + 1,  
            'updated_at' => gettime(),
            'log' => isset($result) ? json_encode($result) : $wallet_orders_ruttien['log']
        ], " `id` = '".$wallet_orders_ruttien['id']."' ");
       return isset($error) ? $error : 'Lỗi cURL: admin check kỹ lại đơn này trước khi chuyển lại';
    }
}


   function historyWebme($token, $order_code)
   {
	$dataPost = array(
		'api_key'			=> $token,
		'order_code'			=> $order_code,
    );
	$curl = curl_init();
	curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://'.$_ENV['LINK_API_RUTTIEN'].'/api/client/get_order',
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
	curl_close($curl);
    return json_decode($response, true);
    }
    public function getHistoryMomo($token)
    {
    return 0;
    }
    public function balanceMomo($token)
    {
    return 0;
    }
    
    public function list_bank() {
	$dataPost = array(
		'api_key'			=> '',
    );
	$curl = curl_init();
	curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://'.$_ENV['LINK_API_RUTTIEN'].'/api/client/withdraw_banks',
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
	curl_close($curl);
    return json_decode($response, true);
}
   
}
