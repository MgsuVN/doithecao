<?php
if (!defined('IN_SITE')) {
    die('The Request Not Found');
}
$base_url = 'https://'.$_ENV['LINK_WEB_MINH']; 
$list_loaithe = [
    'Viettel',
    'Vinaphone',
      'Garena',
        'Zing',
    'Mobifone',
       'VNMOBI',
              'APPOTA',
    'Gate',
    'Vcoin',
      'SCOIN',
];

function status_order($data)
{
    if ($data == 'pending'){
        $show = '<span class="badge badge-info badge-module">Đang xử lý</span>';
    }
    else if ($data == 'completed'){
        $show = '<span class="badge badge-success badge-module">Hoàn thành</span>';
    }
    else if ($data == 'failed'){
        $show = '<span class="badge badge-warning badge-module">Chuyển lỗi</span>';
    }
    else if ($data == 'canceled'){
        $show = '<span class="badge badge-danger badge-module">Đã hủy</span>';
    }
    else if ($data == 'none'){
        $show = '<span class="badge badge-secondary badge-module">Đơn nháp</span>';
    }
     else if ($data == 'processing'){
        $show = '<span class="badge badge-warning badge-module">Đang thao tác</span>';
    }
    else if ($data == 'hold'){
        $show = '<span class="badge badge-warning badge-module">Chờ duyệt</span>';
    }else if ($data == 'pendings'){
        $show = '<span class="badge badge-warning badge-module">Chờ thanh toán</span>';
    }
    else{
        $show = '<span class="badge badge-warning">Trạng thái không xác định</span>';
    }
    return $show;
}
function GetCorrectMTime($filePath)
{
    $time = filemtime($filePath);

    $isDST = (date('I', $time) == 1);
    $systemDST = (date('I') == 1);

    $adjustment = 0;

    if ($isDST === false && $systemDST === true)
        $adjustment = 3600;
    elseif ($isDST === true && $systemDST === false)
        $adjustment = -3600;

    return ($time + $adjustment);
}
function realFileSize($path)
{
    if (!file_exists($path) || !is_readable($path)) {
        return false;
    }

    $size = filesize($path);

    if ($size < 0) {
        return false;
    }

    if ($size < PHP_INT_MAX) {
        return $size;
    }

    $file = fopen($path, 'rb');
    if (!$file) {
        return false;
    }

    fseek($file, 0, SEEK_END);
    $size = ftell($file);

    fclose($file);

    return $size;
}
function FileSizeConvert($bytes)
{
    $bytes = floatval($bytes);
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    $base = 1024;

    for ($i = 0; $i < count($units); $i++) {
        if ($bytes >= $base) {
            $result = $bytes / $base;
            $result = number_format($result, 2) . ' ' . $units[$i];
            break;
        }
        $base /= 1024;
    }

    return $result;
}
function dirToArray($dir)
{
    $result = array();

    $cdir = scandir($dir);
    foreach ($cdir as $key => $value) {
        if (!in_array($value, array(".", ".."))) {
            if (is_dir($dir . DIRECTORY_SEPARATOR . $value)) {
                $result[$value] = dirToArray($dir . DIRECTORY_SEPARATOR . $value);
            } else {
                $result[] = $value;
            }
        }
    }

    return $result;
}
function create_slug($string)
{
    $search = array(
        '#(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)#',
        '#(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)#',
        '#(ì|í|ị|ỉ|ĩ)#',
        '#(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)#',
        '#(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)#',
        '#(ỳ|ý|ỵ|ỷ|ỹ)#',
        '#(đ)#',
        '#(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)#',
        '#(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)#',
        '#(Ì|Í|Ị|Ỉ|Ĩ)#',
        '#(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)#',
        '#(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)#',
        '#(Ỳ|Ý|Ỵ|Ỷ|Ỹ)#',
        '#(Đ)#',
        "/[^a-zA-Z0-9\-\_]/",
    );
    $replace = array(
        'a',
        'e',
        'i',
        'o',
        'u',
        'y',
        'd',
        'A',
        'E',
        'I',
        'O',
        'U',
        'Y',
        'D',
        '-',
    );
    $string = preg_replace($search, $replace, $string);
    $string = preg_replace('/(-)+/', '-', $string);
    $string = strtolower($string);
    return $string;
}

// Hàm redirect
function redirect($url)
{
    header("Location: {$url}");
    exit();
}

function getLocation($ip)
{
    $url = "http://ipinfo.io/" . $ip;
    $location = json_decode(file_get_contents($url), true);
    return $location;
}
function is_phone_or_email($string) {
    // Kiểm tra xem chuỗi có khớp với định dạng số điện thoại không
    if (preg_match("/^[0-9]{10,11}$/", $string)) 
    {
        return 1;
    }
    //   if (preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $string)) {
    // Kiểm tra xem chuỗi có khớp với định dạng email không
    if (filter_var($string, FILTER_VALIDATE_EMAIL)) 
    {
        return 2;
    }
    
    // Nếu chuỗi không khớp với cả hai định dạng, trả về false
    return false;
}

function checkEmailFormat($email) {
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return true;
    } else {
        return false;
    }
}
function isValidUsername($username) {
    // Tên đăng nhập phải chứa từ 6 đến 20 ký tự
    if (strlen($username) < 6 || strlen($username) > 20) {
        return false;
    }
    // Tên đăng nhập chỉ có thể chứa các ký tự chữ cái, số, dấu gạch dưới và dấu chấm
    if (!preg_match('/^[a-zA-Z0-9_.]+$/', $username)) {
        return false;
    }
    return true;
}
function checkPhoneNumber($phoneNumber) {
  // Kiểm tra định dạng của số điện thoại bằng regular expression
  // Số điện thoại có thể bắt đầu bằng + hoặc số 0 (VD: 090, 0123, +8490, +84123)
  // Số điện thoại phải có 10 đến 11 chữ số
  if (preg_match('/^(?:\+|0)[0-9]{9,10}$/', $phoneNumber)) {
        return true;
    }
    else{
        return false;
    }
}
function getRowRealtime($table, $id, $row)
{
    global $IULA;
    return $IULA->get_row("SELECT * FROM `$table` WHERE `id` = '$id' ")[$row];
}



function insert_options($name, $value){
    global $IULA;
    if(!$IULA->get_row("SELECT * FROM `options` WHERE `name` = '$name' "))
    {
        $IULA->insert("options", [
            'name'  => $name,
            'value' => $value
        ]);
    }
}
function get_chietkhau_recharge_game($items, $userNhomCk = null) {
    $nhomCk = $userNhomCk ?: 'nhom_ck_1';
    if (!empty($items) && isset($items[0][$nhomCk])) {
        return [
            'ck' => $items[0][$nhomCk]
        ];
    }
    return [
        'ck' => 0
    ];
}
function get_chietkhau_recharge_mobile_value($itemsJson, $value, $userGroup) {
    $items = json_decode($itemsJson, true);
    if (!is_array($items)) return 0;

    $groupKey = in_array($userGroup, ['nhom_ck_1', 'nhom_ck_2', 'nhom_ck_3', 'nhom_ck_4']) ? $userGroup : 'nhom_ck_1';

    foreach ($items as $item) {
        if (isset($item['value']) && $item['value'] == $value) {
            return isset($item[$groupKey]) ? floatval($item[$groupKey]) : 0;
        }
    }

    return 0;
}

function get_chietkhau_recharge_mobile($itemsJson, $userGroup) {
    $items = json_decode($itemsJson, true);
    if (!is_array($items)) return [];

    $groupKey = isset($userGroup) && in_array($userGroup, ['nhom_ck_1', 'nhom_ck_2', 'nhom_ck_3', 'nhom_ck_4'])
        ? $userGroup
        : 'nhom_ck_1';

    $discounts = [];
    foreach ($items as $item) {
        $discounts[] = isset($item[$groupKey]) ? floatval($item[$groupKey]) : 0;
    }
    return $discounts;
}
function format_amount($amount) {
    $amount = str_replace('.', '', $amount);
    $amount = (int) $amount;
    return $amount;
}
function isValidAmount($amount, $min, $max, $step) {

    if ($amount < $min) {
        die_msg_nencer_err("Số tiền phải lớn hơn hoặc bằng " . number_format($min));
    }
    if ($amount > $max) {
        die_msg_nencer_err("Số tiền phải nhỏ hơn hoặc bằng " . number_format($max));
    }    
    if ($amount % $step !== 0) {
        die_msg_nencer_err("Số tiền phải là bội số của " . number_format($step));
    }

    return true;
}

function getUser($id, $row){
    $IULA = new IULA();
    return $IULA->get_row("SELECT * FROM `users` WHERE `id` = '$id' ")[$row];
}
function getCat($id, $row){
    $IULA = new IULA();
    $dichvuright = $IULA->get_row("SELECT * FROM `rechargews_cat` WHERE `id` = '$id' ")[$row];
    if ($dichvuright){
        return $dichvuright;
    }
    else{
        return 'Vui lòng cập nhật danh mục';
    }
}
function BASE_URL($url)
{
    global $base_url;
    return $base_url.'/'.$url;
}
function gettime()
{
    return date('Y/m/d H:i:s', time());
}
function xss($data)
{
    // Fix &entity\n;
    $data = str_replace(array('&amp;', '&lt;', '&gt;'), array('&amp;amp;', '&amp;lt;', '&amp;gt;'), $data);
    $data = preg_replace('/(&#*\w+)[\x00-\x20]+;/u', '$1;', $data);
    $data = preg_replace('/(&#x*[0-9A-F]+);*/iu', '$1;', $data);
    $data = html_entity_decode($data, ENT_COMPAT, 'UTF-8');

    // Remove any attribute starting with "on" or xmlns
    $data = preg_replace('#(<[^>]+?[\x00-\x20"\'])(?:on|xmlns)[^>]*+>#iu', '$1>', $data);

    // Remove javascript: and vbscript: protocols
    $data = preg_replace('#([a-z]*)[\x00-\x20]*=[\x00-\x20]*([`\'"]*)[\x00-\x20]*j[\x00-\x20]*a[\x00-\x20]*v[\x00-\x20]*a[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', '$1=$2nojavascript...', $data);
    $data = preg_replace('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*v[\x00-\x20]*b[\x00-\x20]*s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:#iu', '$1=$2novbscript...', $data);
    $data = preg_replace('#([a-z]*)[\x00-\x20]*=([\'"]*)[\x00-\x20]*-moz-binding[\x00-\x20]*:#u', '$1=$2nomozbinding...', $data);

    // Only works in IE: <span style="width: expression(alert('Ping!'));"></span>
    $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?expression[\x00-\x20]*\([^>]*+>#i', '$1>', $data);
    $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?behaviour[\x00-\x20]*\([^>]*+>#i', '$1>', $data);
    $data = preg_replace('#(<[^>]+?)style[\x00-\x20]*=[\x00-\x20]*[`\'"]*.*?s[\x00-\x20]*c[\x00-\x20]*r[\x00-\x20]*i[\x00-\x20]*p[\x00-\x20]*t[\x00-\x20]*:*[^>]*+>#iu', '$1>', $data);

    // Remove namespaced elements (we do not need them)
    $data = preg_replace('#</*\w+:\w[^>]*+>#i', '', $data);

    do {
        // Remove really unwanted tags
        $old_data = $data;
        $data = preg_replace('#</*(?:applet|b(?:ase|gsound|link)|embed|frame(?:set)?|i(?:frame|layer)|l(?:ayer|ink)|meta|object|s(?:cript|tyle)|title|xml)[^>]*+>#i', '', $data);
    } while ($old_data !== $data);

    // we are done...
    $nguyenduong = htmlspecialchars(addslashes(trim($data)));

    return $nguyenduong;
}
function format_cash($price)
{
    return str_replace(",", ".", number_format($price));
}
function curl_get($url)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Bỏ kiểm tra SSL
    $data = curl_exec($ch);
    
    curl_close($ch);
    return $data;
}
function random($string, $int)
{  
    return substr(str_shuffle($string), 0, $int);
}

function check_img($img)
{
    $filename = $_FILES[$img]['name'];
    $ext = explode(".", $filename);
    $ext = end($ext);
    $valid_ext = array("png","jpeg","jpg","PNG","JPEG","JPG","gif","GIF");
    if(in_array($ext, $valid_ext))
    {
        return true;
    }
}

function die_msg_nencer_err($text)
{
    return die('<div class="alert alert-danger alert-dismissible alert-custom ">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
          <li>'.$text.' </li>
    </div>');
}
function die_msg_nencer_scr($text)
{
    return die('<div class="alert alert-success alert-dismissible alert-custom ">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
          <li>'.$text.'</li>
    </div>');
}

function msg_napthe_err($text)
{
    return ('<div class="alert alert-danger alert-dismissible alert-custom ">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
         <li>'.$text.'</li>
    </div>');
}
function msg_napthe_scr($text)
{
    return ('<div class="alert alert-success alert-dismissible alert-custom ">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        <li> '.$text.'</li>
    </div>');
}
function link_msg_nencer_err($text, $url, $time)
{
    return die('<div class="alert alert-danger alert-dismissible alert-custom ">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
          <li>'.$text.'</li>
    </div><script type="text/javascript">setTimeout(function(){ location.href = "'.$url.'" },'.$time.');</script>');
}
function link_msg_nencer_scr($text, $url, $time)
{
    return die('<div class="alert alert-success alert-dismissible alert-custom ">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
         <li> '.$text.'</li>
    </div><script type="text/javascript">setTimeout(function(){ location.href = "'.$url.'" },'.$time.');</script>');
}

// response mới
function use_msg_success($text)
{
    return die('<script type="text/javascript">Swal.fire("Thành Công", "'.$text.'","success");</script>');
}
function use_msg_error($text)
{
    return die('<script type="text/javascript">Swal.fire("Thất Bại", "'.$text.'","error");</script>');
}
function use_msg_success_link($text, $url, $time)
{
    return die('<script type="text/javascript">Swal.fire("Thành Công", "'.$text.'","success");
    setTimeout(function(){ location.href = "'.$url.'" },'.$time.');</script>');
}
function use_msg_error_link($text, $url, $time)
{
    return die('<script type="text/javascript">Swal.fire("Thất Bại", "'.$text.'","error");
    setTimeout(function(){ location.href = "'.$url.'" },'.$time.');</script>');
}

function msg_cute_success($text)
{
    return die('<script type="text/javascript">cuteToast({
        type:  "success" ,
        message: "'.$text.'" ,
        timer: 5000
    }); </script>');
}
function msg_cute_error($text)
{
    return die('<script type="text/javascript">cuteToast({
        type:  "error" ,
        message: "'.$text.'" ,
        timer: 5000
    }); </script>');
}
function status_chargings($data)
{
    if ($data == '1'){
        $show = '<span class="badge badge-success badge-module">Thành công</span>';
    }
     else if ($data == '99'){
        $show = '<span class="badge badge-info badge-module">Chờ xử lý</span>';
    }
    else if ($data == '2'){
        $show = '<span class="badge badge-info badge-module">Sai mệnh giá</span>';
    }
    else if ($data == '3'){
        $show = '<span class="badge badge-danger badge-module">Thất bại</span>';
    }
    else if ($data == '4'){
        $show = '<span class="badge badge-warning badge-module">Bảo trì</span>';
    }
    else{
        $show = '<span class="badge badge-warning">Khác</span>';
    }
    return $show;
}

function check_status_ApiWebme($status, $mess)
    {
    $messages = [
        '1' => 'Thành công đẩy đơn rút qua webme',
        '2' => 'Không tìm thấy người dùng',
        '3' => 'Dữ liệu không hợp lệ',
        '4' => 'Số tiền không hợp lệ',
        '5' => 'Web mẹ không hỗ trợ ngân hàng này, Hoặc bị sai mã ngân hàng, vui lòng báo súp pót nhé',
        '6' => 'Không tìm thấy vi',
        '7' => 'Số dư tại web mẹ không đủ',
        '8' => 'Hạn mức rút tiền không hợp lệ tại webme',
        '9' => 'Rút tiền không thành công, Loi không xác định, admin vui lòng kiểm tra',
        '10' => 'Lỗi khi tạo đơn hàng rút tiền',
        '11' => 'Ngân hàng này bị tắt tại web mẹ',
        '12' => 'Không hỗ trợ loại tiền này',
        '404' => $mess,
    ];
    if (array_key_exists($status, $messages)) {
        return $messages[$status] .$mess;
    } else {
        return 'Không rõ';
    }
   }
   
function check_zip($img)
{
    $filename = $_FILES[$img]['name'];
    $ext = explode(".", $filename);
    $ext = end($ext);
    $valid_ext = array("zip","ZIP");
    if(in_array($ext, $valid_ext))
    {
        return true;
    }
}
function pagination($url, $start, $total, $kmess)
{
    $out[] = ' <div class="paging_simple_numbers"><ul class="pagination">';
    $neighbors = 2;
    if ($start >= $total) $start = max(0, $total - (($total % $kmess) == 0 ? $kmess : ($total % $kmess)));
    else $start = max(0, (int)$start - ((int)$start % (int)$kmess));
    $base_link = '<li class="paginate_button page-item previous "><a class="page-link" href="' . strtr($url, array('%' => '%%')) . 'page=%d' . '">%s</a></li>';
    $out[] = $start == 0 ? '' : sprintf($base_link, $start / $kmess, 'Previous');
    if ($start > $kmess * $neighbors) $out[] = sprintf($base_link, 1, '1');
    if ($start > $kmess * ($neighbors + 1)) $out[] = '<li class="paginate_button page-item previous disabled"><a class="page-link">...</a></li>';
    for ($nCont = $neighbors;$nCont >= 1;$nCont--) if ($start >= $kmess * $nCont) {
        $tmpStart = $start - $kmess * $nCont;
        $out[] = sprintf($base_link, $tmpStart / $kmess + 1, $tmpStart / $kmess + 1);
    }
    $out[] = '<li class="paginate_button page-item previous active"><a class="page-link">' . ($start / $kmess + 1) . '</a></li>';
    $tmpMaxPages = (int)(($total - 1) / $kmess) * $kmess;
    for ($nCont = 1;$nCont <= $neighbors;$nCont++) if ($start + $kmess * $nCont <= $tmpMaxPages) {
        $tmpStart = $start + $kmess * $nCont;
        $out[] = sprintf($base_link, $tmpStart / $kmess + 1, $tmpStart / $kmess + 1);
    }
    if ($start + $kmess * ($neighbors + 1) < $tmpMaxPages) $out[] = '<li class="paginate_button page-item previous disabled"><a class="page-link">...</a></li>';
    if ($start + $kmess * $neighbors < $tmpMaxPages) $out[] = sprintf($base_link, $tmpMaxPages / $kmess + 1, $tmpMaxPages / $kmess + 1);
    if ($start + $kmess < $total)
    {
        $display_page = ($start + $kmess) > $total ? $total : ($start / $kmess + 2);
        $out[] = sprintf($base_link, $display_page, 'Next');
    }
    $out[] = '</ul></div>';
    return implode('', $out);
}


function myip()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']))     
    {  
        $ip_address = $_SERVER['HTTP_CLIENT_IP'];  
    }  
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))    
    {  
        $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];  
    }  
    else  
    {  
        $ip_address = $_SERVER['REMOTE_ADDR'];  
    }
    return $ip_address;
}
function timeAgo($time_ago)
{
    $time_ago   = date("Y-m-d H:i:s", $time_ago);
    $time_ago   = strtotime($time_ago);
    $cur_time   = time();
    $time_elapsed   = $cur_time - $time_ago;
    $seconds    = $time_elapsed ;
    $minutes    = round($time_elapsed / 60 );
    $hours      = round($time_elapsed / 3600);
    $days       = round($time_elapsed / 86400 );
    $weeks      = round($time_elapsed / 604800);
    $months     = round($time_elapsed / 2600640 );
    $years      = round($time_elapsed / 31207680 );
    // Seconds
    if($seconds <= 60)
    {
        return "$seconds giây trước";
    }
    //Minutes
    else if($minutes <= 60)
    {
        return "$minutes phút trước";
    }
    //Hours
    else if($hours <= 24)
    {
        return "$hours tiếng trước";
    }
    //Days
    else if($days <= 7)
    {
        if($days == 1)
        {
            return "Hôm qua";
        }
        else
        {
            return "$days ngày trước";
        }
    }
    //Weeks
    else if($weeks <= 4.3)
    {
        return "$weeks tuần trước";
    }
    //Months
    else if($months <=12)
    {
        return "$months tháng trước";
    }
    //Years
    else
    {
        return "$years năm trước";
    }
}
function timeAgo2($time_ago)
{
    $time_ago   = date("Y-m-d H:i:s", $time_ago);
    $time_ago   = strtotime($time_ago);
    $time_elapsed   = $time_ago;
    $seconds    = $time_elapsed ;
    $minutes    = round($time_elapsed / 60);
    $hours      = round($time_elapsed / 3600);
    $days       = round($time_elapsed / 86400);
    $weeks      = round($time_elapsed / 604800);
    $months     = round($time_elapsed / 2600640);
    $years      = round($time_elapsed / 31207680);
    // Seconds
    if ($seconds <= 60) {
        return "$seconds giây";
    }
    //Minutes
    elseif ($minutes <= 60) {
        return "$minutes phút";
    }
    //Hours
    elseif ($hours <= 24) {
        return "$hours tiếng";
    }
    //Days
    elseif ($days <= 7) {
        if ($days == 1) {
            return "$days ngày";
        } else {
            return "$days ngày";
        }
    }
    //Weeks
    elseif ($weeks <= 4.3) {
        return "$weeks tuần";
    }
    //Months
    elseif ($months <=12) {
        return "$months tháng";
    }
    //Years
    else {
        return "$years năm";
    }
}

