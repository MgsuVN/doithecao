<?php
    $title = $base_url.$_SERVER['REQUEST_URI'];
    require_once(__DIR__."/../../../models/is_admin.php");
    require_once(__DIR__."/../../../backend/page/views/header.php");
    require_once(__DIR__."/../../../backend/page/views/nav.php");

$sotin1trang = 20 ;
if(!empty($_GET['page']))
{
$page = xss(intval($_GET['page']));}
else
{
    $page = 1;
}
$from = ($page - 1) * $sotin1trang;


$where = ' `id` > 0 ';

    

$paygates_logs= " SELECT * FROM `paygates_logs` WHERE $where ORDER BY id DESC LIMIT $from,$sotin1trang ";
  
?>
      <div class="cpanel-body">
            <div class="row">
                <div class="col-12">
                    <div class="cpanel-heading">
    <div class="cpanel-heading_wrap">
        <div class="heading-title">
                    </div>
            </div>
    </div>                </div>
            </div>
                <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-12">
                                <div class="card">

                    <div class="card-header" style="border-bottom: 0">
                        <h3 class="card-title">Danh sách mã liên ngân hàng</h3>
                    </div>
                    <!-- /.card-header -->

                        <div class="card-body" style="padding-top: 0;">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table id="example1" class="table table-bordered table-striped dataTable">
                                        <thead>
                                        <tr>
                                            <th>Mã liên ngân hàng</th>
                                            <th>Mã ngân hàng</th>
                                            <th>Tên</th>
                                            <th>Mô tả</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                                                                                                                    <tr>
                                                    <td><strong class="text-red">970455</strong></td>
                                                    <td>IBK</td>
                                                    <td>NGAN HANG CONG NGHIEP HAN QUOC (IBK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970456</strong></td>
                                                    <td>970456</td>
                                                    <td>NGAN HANG CONG NGHIEP HAN QUOC CHI NHANH HCM (IBK HCM)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970421</strong></td>
                                                    <td>970421</td>
                                                    <td>NGAN HANG LIEN DOANH VIET - NGA (VRB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970405</strong></td>
                                                    <td>970405</td>
                                                    <td>NGAN HANG NN VA PTNT VIETNAM (AGRIBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">801011</strong></td>
                                                    <td>801011</td>
                                                    <td>NGAN HANG NONGHYUP CHI NHANH HA NOI (NHB HN)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970416</strong></td>
                                                    <td>ACB</td>
                                                    <td>NGAN HANG TMCP A CHAU (ACB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970425</strong></td>
                                                    <td>ABB</td>
                                                    <td>NGAN HANG TMCP AN BINH (ABBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970409</strong></td>
                                                    <td>970409</td>
                                                    <td>NGAN HANG TMCP BAC A (NASB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970454</strong></td>
                                                    <td>970454</td>
                                                    <td>NGAN HANG TMCP BAN VIET (VIETCAPITAL BANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970438</strong></td>
                                                    <td>BVB</td>
                                                    <td>NGAN HANG TMCP BAO VIET (BVB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970449</strong></td>
                                                    <td>970449</td>
                                                    <td>NGAN HANG TMCP BUU DIEN LIEN VIET (LPB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970415</strong></td>
                                                    <td>CTG</td>
                                                    <td>NGAN HANG TMCP CONG THUONG VIET NAM (VIETINBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970412</strong></td>
                                                    <td>970412</td>
                                                    <td>NGAN HANG TMCP DAI CHUNG VIET NAM (PVCOMBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970414</strong></td>
                                                    <td>OJB</td>
                                                    <td>NGAN HANG TMCP DAI DUONG (OCEANBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970408</strong></td>
                                                    <td>GPB</td>
                                                    <td>NGAN HANG TMCP DAU KHI TOAN CAU (GPB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970418</strong></td>
                                                    <td>BIDV</td>
                                                    <td>NGAN HANG TMCP DAU TU VA PHAT TRIEN VIET NAM (BIDV)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970406</strong></td>
                                                    <td>970406</td>
                                                    <td>NGAN HANG TMCP DONG A (DONGABANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970440</strong></td>
                                                    <td>SEAB</td>
                                                    <td>NGAN HANG TMCP DONG NAM A (SEABANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970426</strong></td>
                                                    <td>MSB</td>
                                                    <td>NGAN HANG TMCP HANG HAI VIET NAM (MSB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970452</strong></td>
                                                    <td>970452</td>
                                                    <td>NGAN HANG TMCP KIEN LONG (KIENLONGBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970428</strong></td>
                                                    <td>NAMABA</td>
                                                    <td>NGAN HANG TMCP NAM A (NAMABANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970436</strong></td>
                                                    <td>VCB</td>
                                                    <td>NGAN HANG TMCP NGOAI THUONG VIET NAM (VIETCOMBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970437</strong></td>
                                                    <td>HDB</td>
                                                    <td>NGAN HANG TMCP PHAT TRIEN TP.HCM (HDB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970448</strong></td>
                                                    <td>OCB</td>
                                                    <td>NGAN HANG TMCP PHUONG DONG (OCB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970401</strong></td>
                                                    <td>MHB</td>
                                                    <td>NGAN HANG TMCP PT NHA DONG BANG SONG CUU LONG</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970422</strong></td>
                                                    <td>MB</td>
                                                    <td>NGAN HANG TMCP QUAN DOI (MB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970419</strong></td>
                                                    <td>NCB</td>
                                                    <td>NGAN HANG TMCP QUOC DAN (NCB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970441</strong></td>
                                                    <td>970441</td>
                                                    <td>NGAN HANG TMCP QUOC TE VIB</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970429</strong></td>
                                                    <td>SCB</td>
                                                    <td>NGAN HANG TMCP SAI GON (SCB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970443</strong></td>
                                                    <td>SHB</td>
                                                    <td>NGAN HANG TMCP SAI GON - HA NOI (SHB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970400</strong></td>
                                                    <td>970400</td>
                                                    <td>NGAN HANG TMCP SAI GON CONG THUONG (SAIGONBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970403</strong></td>
                                                    <td>970403</td>
                                                    <td>NGAN HANG TMCP SAI GON THUONG TIN (SACOMBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970423</strong></td>
                                                    <td>TPB</td>
                                                    <td>NGAN HANG TMCP TIEN PHONG (TPBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970427</strong></td>
                                                    <td>970427</td>
                                                    <td>NGAN HANG TMCP VIET A (VAB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970432</strong></td>
                                                    <td>VPB</td>
                                                    <td>NGAN HANG TMCP VIET NAM THINH VUONG (VPBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">546034</strong></td>
                                                    <td>546034</td>
                                                    <td>NGAN HANG TMCP VIET NAM THINH VUONG - NH SO CAKE BY VPBANK (CAKE)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">546035</strong></td>
                                                    <td>546035</td>
                                                    <td>NGAN HANG TMCP VIET NAM THINH VUONG - NH SO UBANK BY VPBANK (UBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970433</strong></td>
                                                    <td>970433</td>
                                                    <td>NGAN HANG TMCP VIET NAM THUONG TIN (VIETBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970430</strong></td>
                                                    <td>970430</td>
                                                    <td>NGAN HANG TMCP XANG DAU PETROLIMEX (PG BANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970431</strong></td>
                                                    <td>EIB</td>
                                                    <td>NGAN HANG TMCP XUAT NHAP KHAU VIET NAM (EXIMBANK)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">888999</strong></td>
                                                    <td>IVB</td>
                                                    <td>NGAN HANG TNHH INDOVINA</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970434</strong></td>
                                                    <td>IVB</td>
                                                    <td>NGAN HANG TNHH INDOVINA</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">422589</strong></td>
                                                    <td>CIMB</td>
                                                    <td>NGAN HANG TNHH MTV CIMB (CIMB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970442</strong></td>
                                                    <td>HLB</td>
                                                    <td>NGAN HANG TNHH MTV HONGLEONG VIET NAM</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">458761</strong></td>
                                                    <td>HSBC</td>
                                                    <td>NGAN HANG TNHH MTV HSBC (VIET NAM)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970439</strong></td>
                                                    <td>VID</td>
                                                    <td>NGAN HANG TNHH MTV PUBLIC VIET NAM (PBVN)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970424</strong></td>
                                                    <td>970424</td>
                                                    <td>NGAN HANG TNHH MTV SHINHAN VIET NAM (SHBVN)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970410</strong></td>
                                                    <td>970410</td>
                                                    <td>NGAN HANG TNHH MTV STANDARD CHARTERED VIETNAM (SCVN)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970458</strong></td>
                                                    <td>UOB</td>
                                                    <td>NGAN HANG TNHH MTV UNITED OVERSEAS BANK (UOB)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970457</strong></td>
                                                    <td>WOO</td>
                                                    <td>NGAN HANG WOORIBANK</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                            <tr>
                                                    <td><strong class="text-red">970444</strong></td>
                                                    <td>CBBANK</td>
                                                    <td>TM TNHH MTV Xay dung Viet Nam (CBBank)</td>
                                                    <td>Localbank_TCB</td>
                                                </tr>
                                                                                                                            </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
        </div>
   
<?php 
    require_once(__DIR__."/../../../backend/page/views/footer.php");
?>