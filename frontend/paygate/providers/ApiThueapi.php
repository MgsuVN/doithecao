<?php

if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
class ApiThueapi {
    private $IULA;
    public function __construct(IULA $IULA)
    {
        $this->IULA = $IULA;
    }
    public function historyVcb($password, $AccountNumber, $Token)
    {
    $base_url = 'https://thueapi.net/api/bank/';
    $bank = 'vcb';
    $endpoint = $base_url . $bank . '/getTransaction';
    $headers = [
    'Content-Type: application/json',
   ];
   $data = [
    "token" => $Token,
    "password" => $password,
    "accountNumber" => $AccountNumber
   ];
   $ch = curl_init();
   curl_setopt($ch, CURLOPT_URL, $endpoint);
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
   curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
   curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
   try {
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        throw new Exception(curl_error($ch));
    }
    curl_close($ch);
    return json_decode($response, true);
   } catch (Exception $e) {
    return  '';
    echo 'Error: ' . $e->getMessage();
   }
    return  '';
 }
    public function historyMb($password, $AccountNumber, $Token)
    {
    $base_url = 'https://thueapi.net/api/bank/';
    $bank = 'mbb';
    $endpoint = $base_url . $bank . '/getTransaction';
    $headers = [
    'Content-Type: application/json',
   ];
   $data = [
    "token" => $Token,
    "password" => $password,
    "accountNumber" => $AccountNumber
   ];
   $ch = curl_init();
   curl_setopt($ch, CURLOPT_URL, $endpoint);
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
   curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
   curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
   try {
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        throw new Exception(curl_error($ch));
    }
    curl_close($ch);
    return json_decode($response, true);
   } catch (Exception $e) {
    return  '';
    echo 'Error: ' . $e->getMessage();
   }
    return  '';
    }
    
    public function transferMomo($wallet_orders_ruttien, $token, $password)
    {
     	$dataPost = array(
		"token"			=> $token,
	    "numberPhone"			=> $wallet_orders_ruttien['account_num'],
	    "amount"			=> $wallet_orders_ruttien['net_amount'],
	    "comment"			=> $wallet_orders_ruttien['description'],  
	    "password"			=> $password 
    );
	$curl = curl_init();
	curl_setopt_array($curl, array(
	CURLOPT_URL => 'https://thueapi.net/api/wallet/momo/sendMoney',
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
        if ($result['success'] ==  true && !isset($data['error']['message'])) {
            // Cập nhật thông tin cho trạng thái hoàn thành
            $this->IULA->update("wallet_orders_ruttien", [
                'status' => 'completed', 
                'message' => $result['message'] ?? 'Chuyển tiền thành công',
                'client_note' => 'Đã chuyển tiền',
                'payment_trans_id' => isset($result['data']['transId']) ? $result['data']['transId'] : '',
                'updated_at' => gettime(),
                'log' => isset($result) ? json_encode($result) : ''
            ], " `id` = '".$wallet_orders_ruttien['id']."' ");

            if ( $result['data']['postBalance']) {
                // Cập nhật số dư trong bảng paygates
                $this->IULA->update("paygates", ['balance' =>  $result['data']['postBalance']], "`code` = 'Momo'");
            }
        } else {
            // Cập nhật thông tin cho trạng thái thất bại
            $this->IULA->update("wallet_orders_ruttien", [
                'status' => 'failed', 
                'message' => $result['message'] ?? 'Chuyển tiền thất bại',
                'client_note' => 'Đang chuyển tiền',
                'payment_trans_id' => isset($result['data']['transId']) ? $result['data']['transId'] : '',
                'failed_pay' => $wallet_orders_ruttien['failed_pay'] + 1,  
                'updated_at' => gettime(),
                'log' => isset($result) ? json_encode($result) : $wallet_orders_ruttien['log']
            ], " `id` = '".$wallet_orders_ruttien['id']."' ");
        }
    } else {
        // Cập nhật thông tin cho trạng thái hold khi có lỗi cURL
        $this->IULA->update("wallet_orders_ruttien", [
            'status' => 'hold', 
            'message' => isset($error) ? $error : 'Lỗi cURL: admin check kỹ lại đơn này trước khi chuyển lại',
            'client_note' => 'Đang chuyển tiền',
            'payment_trans_id' => isset($result['data']['transId']) ? $result['data']['transId'] : '',
            'failed_pay' => $wallet_orders_ruttien['failed_pay'] + 1,  
            'updated_at' => gettime(),
            'log' => isset($result) ? json_encode($result) : $wallet_orders_ruttien['log']
        ], " `id` = '".$wallet_orders_ruttien['id']."' ");
    }
}
    public function getHistoryMomo($token)
    {
     $url = 'https://thueapi.net/api/wallet/momo/getTransaction';
    $data = array('token' => $token);
    $json_data = json_encode($data);
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
    $result = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
   
    $response = json_decode($result, true);
    if ($response['success'] !== true) {
    return '';
    }
    return json_decode($response, true);
    }
    public function balanceMomo($token)
    {
    return 0;
    }
   
}
