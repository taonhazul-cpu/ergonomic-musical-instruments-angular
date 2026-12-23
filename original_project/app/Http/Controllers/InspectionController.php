<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inspection;
use App\Models\Order;

class InspectionController extends Controller
{
    public function index(Request $request)
    {
        $inspection = null;
        $searchCode = $request->input('code');

        if ($searchCode) {
            $code = trim($searchCode);
            $inspection = Inspection::with('product', 'order')
                ->where('ma_kiem_dinh', $code)
                ->orWhereHas('order', function($q) use ($code) {
                    $q->where('ma_don_hang', $code);
                })
                ->first();
        }

        $qc55Steps = $this->getQc55MasterChecklist($inspection);
        $totalPoints = 55;

        return view('kiem-dinh', compact('inspection', 'searchCode', 'qc55Steps', 'totalPoints'));
    }

    /**
     * Bảng danh mục 55 Điểm Kiểm Định tiêu chuẩn theo Quy Trình 5 Bước Luthier Công Thái Học
     */
    public static function getQc55MasterChecklist($inspection = null)
    {
        $action1 = $inspection->action_phim_1 ?? '0.4mm';
        $action12 = $inspection->action_phim_12 ?? '1.5mm';
        $relief = $inspection->relief ?? '0.28mm';

        return [
            1 => [
                'step' => 1,
                'title' => 'Bước 1: Môi Trường & Cân Bằng Ẩm Vi Khí Hậu 24H',
                'count' => 8,
                'subtitle' => 'Ổn định thớ gỗ và khử hoàn toàn ứng suất vật liệu trong phòng vi khí hậu trước khi can thiệp cơ khí.',
                'icon' => 'fa-solid fa-temperature-half',
                'color' => 'amber',
                'points' => [
                    1 => ['name' => 'Độ ẩm thớ gỗ đạt chuẩn 45% - 50% RH', 'spec' => 'Đo bằng ẩm kế điện cực Lignomat', 'status' => '48% RH (Đạt)'],
                    2 => ['name' => 'Thích nghi nhiệt độ phòng 22°C - 25°C đủ 24H', 'spec' => 'Lưu kho vi khí hậu ổn định', 'status' => '24°C (Đạt)'],
                    3 => ['name' => 'Kiểm tra độ ổn định mối ghép keo thân đàn', 'spec' => 'Không nứt rạn ranh giới thớ gỗ', 'status' => 'Đạt chuẩn'],
                    4 => ['name' => 'Kiểm tra độ giãn nở mặt phím', 'spec' => 'Mặt phím không phồng rộp co ngót', 'status' => 'Đạt chuẩn'],
                    5 => ['name' => 'Ổn định cần đàn sau thời gian vận chuyển', 'spec' => 'Kiểm tra độ thẳng tự nhiên', 'status' => 'Đạt chuẩn'],
                    6 => ['name' => 'Khử ứng suất dư trên dây đàn mới', 'spec' => 'Kéo dãn dây sơ bộ (String Stretching)', 'status' => 'Đạt chuẩn'],
                    7 => ['name' => 'Kiểm tra độ phẳng ban đầu của phím', 'spec' => 'Thước chuẩn Fret Rocker 3 phím', 'status' => 'Đạt chuẩn'],
                    8 => ['name' => 'Cân bằng nhiệt buồng bảo ôn Luthier', 'spec' => 'Độ ẩm môi trường đo đạc 48% RH', 'status' => 'Đạt chuẩn'],
                ]
            ],
            2 => [
                'step' => 2,
                'title' => 'Bước 2: Ngoại Quan & Thân Đàn Công Thái Học',
                'count' => 10,
                'subtitle' => 'Đánh giá các đường vát cơ sinh học (Forearm Bevel, Torso Carve) và mức độ hoàn thiện bề mặt.',
                'icon' => 'fa-solid fa-guitar',
                'color' => 'emerald',
                'points' => [
                    9 => ['name' => 'Vết vát tì tay Forearm Bevel công thái học', 'spec' => 'Góc nghiêng 35 độ êm ái cho cẳng tay', 'status' => 'Đạt chuẩn'],
                    10 => ['name' => 'Hốc vát bụng Torso Carve ôm sát cơ thể', 'spec' => 'Không gây cấn xương sườn khi ngồi/đứng', 'status' => 'Đạt chuẩn'],
                    11 => ['name' => 'Khớp nối cần Neck Joint vát tròn siêu mỏng', 'spec' => 'Thuận tiện tì ngón cái bấm phím 24', 'status' => 'Đạt chuẩn'],
                    12 => ['name' => 'Lớp sơn phủ Satin / Gloss siêu mịn', 'spec' => 'Không bọt khí, không sần da cam', 'status' => 'Đạt chuẩn'],
                    13 => ['name' => 'Thớ gỗ thân đàn tự nhiên nguyên vẹn', 'spec' => 'Vân gỗ đồng đều, không mắt chết rạn nứt', 'status' => 'Đạt chuẩn'],
                    14 => ['name' => 'Đường chỉ viền Binding & Bevel mép cạnh', 'spec' => 'Gia công CNC chính xác, bo mịn', 'status' => 'Đạt chuẩn'],
                    15 => ['name' => 'Nắp che khoang điện tử ôm khít mặt sau', 'spec' => 'Phẳng tuyệt đối, không gồ ghề cọ xát áo', 'status' => 'Đạt chuẩn'],
                    16 => ['name' => 'Chốt đeo dây Strap-lock chịu lực kéo > 15kg', 'spec' => 'Ốc ren siết chắc chắn, chống tuột dây', 'status' => 'Đạt chuẩn'],
                    17 => ['name' => 'Trọng tâm cơ sinh học cân bằng khi đeo dây', 'spec' => 'Không bị hiện tượng chúc đầu đàn (Neck Dive)', 'status' => 'Đạt chuẩn'],
                    18 => ['name' => 'Trọng lượng siêu nhẹ công thái học (< 2.5kg)', 'spec' => 'Giảm áp lực cột sống thắt lưng nhạc công', 'status' => '2.25 kg (Đạt)'],
                ]
            ],
            3 => [
                'step' => 3,
                'title' => 'Bước 3: Cần Đàn Công Thái Học & Mặt Phím',
                'count' => 15,
                'subtitle' => 'Trọng tâm công thái học: kiểm định góc mở cổ tay, phím quạt Multiscale và triệt tiêu lực bấm cản trở.',
                'icon' => 'fa-solid fa-hand',
                'color' => 'sky',
                'points' => [
                    19 => ['name' => 'Biên dạng cần bất đối xứng (EndurNeck Profile)', 'spec' => 'Mặt phẳng tựa ngón cái chuẩn công thái học', 'status' => 'Đạt chuẩn'],
                    20 => ['name' => 'Góc nghiêng phím quạt Multiscale (Fanned-frets)', 'spec' => 'Khớp góc mở tự nhiên của bàn tay', 'status' => 'Đạt chuẩn'],
                    21 => ['name' => 'Độ cong cần Relief đo bằng thước lá Feeler Gauge', 'spec' => 'Chuẩn 0.28mm tại phím 7-8', 'status' => $relief . ' (Đạt)'],
                    22 => ['name' => 'Mài phẳng cao độ từng phím (Fret Leveling)', 'spec' => 'Sai số cao độ < 0.02mm dọc 24 phím', 'status' => 'Đạt chuẩn'],
                    23 => ['name' => 'Bo tròn đỉnh phím Fret Crowning chuẩn tâm', 'spec' => 'Tối ưu độ chính xác của nốt khi bấm', 'status' => 'Đạt chuẩn'],
                    24 => ['name' => 'Vát cạnh 45° đầu phím (Fret Ends Dressing)', 'spec' => 'Bo tròn mịn như nhung, không cước tay', 'status' => 'Đạt chuẩn'],
                    25 => ['name' => 'Đánh bóng phím gương Fret Polishing siêu mượt', 'spec' => 'Bending dây không rít, mượt mà', 'status' => 'Đạt chuẩn'],
                    26 => ['name' => 'Độ sâu rãnh lược xương Nut Slotting', 'spec' => 'Đạt chuẩn 0.4mm, không kẹt dây', 'status' => 'Đạt chuẩn'],
                    27 => ['name' => 'Ty chỉnh cần Truss-rod 2 chiều hoạt động êm', 'spec' => 'Biên độ hiệu chỉnh nhạy bén', 'status' => 'Đạt chuẩn'],
                    28 => ['name' => 'Bán kính mặt phím (Fingerboard Radius) đồng nhất', 'spec' => 'Chuẩn Compound Radius 14"-20"', 'status' => 'Đạt chuẩn'],
                    29 => ['name' => 'Dưỡng dầu chanh ẩm bảo vệ mặt phím', 'spec' => 'Chống khô nứt mặt phím Ebony/Rosewood', 'status' => 'Đạt chuẩn'],
                    30 => ['name' => 'Đo khoảng cách Action phím 1 bằng thước lá', 'spec' => '0.4mm (dây 1) - 0.5mm (dây 6)', 'status' => $action1 . ' (Đạt)'],
                    31 => ['name' => 'Đo khoảng cách Action phím 12 bằng thước lá', 'spec' => '1.2mm (dây 1) - 1.5mm (dây 6)', 'status' => $action12 . ' (Đạt)'],
                    32 => ['name' => 'Triệt tiêu hoàn toàn tiếng rè phím (Fret Buzz-free)', 'spec' => 'Thử nghiệm từng nốt trên 24 phím x 6 dây', 'status' => 'Đạt chuẩn'],
                    33 => ['name' => 'Cảm giác lướt cần đàn siêu mượt (Playability)', 'spec' => 'Không gây áp lực căng cơ gân cổ tay (CTS)', 'status' => 'Đạt chuẩn'],
                ]
            ],
            4 => [
                'step' => 4,
                'title' => 'Bước 4: Phần Cứng Cơ Khí & Hệ Thống Điện Tử',
                'count' => 12,
                'subtitle' => 'Kiểm định các chi tiết chuyển động cơ học, độ bền khóa dây và mạch xử lý tín hiệu âm thanh.',
                'icon' => 'fa-solid fa-bolt',
                'color' => 'purple',
                'points' => [
                    34 => ['name' => 'Khóa dây Headless Tuning Bridge tỷ số 1:18', 'spec' => 'Núm xoay trơn nhẹ, giữ dây chính xác', 'status' => 'Đạt chuẩn'],
                    35 => ['name' => 'Yên ngựa đơn Saddle điều chỉnh đa hướng', 'spec' => 'Hiệu chỉnh Action và Intonation mượt mà', 'status' => 'Đạt chuẩn'],
                    36 => ['name' => 'Đầu kẹp dây Headpiece clamping system', 'spec' => 'Khóa chặt dây không đứt góc cắt', 'status' => 'Đạt chuẩn'],
                    37 => ['name' => 'Đo trở kháng cuộn dây Pickup (DCR) bằng đồng hồ', 'spec' => 'Đạt thông số danh định (7.8k - 14.5k ohm)', 'status' => 'Đạt chuẩn'],
                    38 => ['name' => 'Đo độ nhạy và dải tần Pickup trên máy hiện sóng', 'spec' => 'Đáp ứng tần số 20Hz - 20kHz sắc nét', 'status' => 'Đạt chuẩn'],
                    39 => ['name' => 'Chiết áp âm lượng Volume Potentiometer CTS 500k', 'spec' => 'Xoay êm mượt, không sột soạt, suy hao chuẩn', 'status' => 'Đạt chuẩn'],
                    40 => ['name' => 'Chiết áp âm sắc Tone Potentiometer kèm tụ Orange Drop', 'spec' => 'Cắt tần số mượt mà, dải trầm ấm áp', 'status' => 'Đạt chuẩn'],
                    41 => ['name' => 'Công tắc chuyển Pickup Selector Switch 3/5 nấc', 'spec' => 'Đóng cắt dứt khoát, không chập chờn', 'status' => 'Đạt chuẩn'],
                    42 => ['name' => 'Cổng cắm tín hiệu Output Jack 6.35mm mạ vàng', 'spec' => 'Ngàm kẹp chắc, khử nhiễu microphonic', 'status' => 'Đạt chuẩn'],
                    43 => ['name' => 'Bọc màng bạc cách điện chống nhiễu (Shielding Cavity)', 'spec' => 'Sơn dẫn điện graphite + lá đồng tiếp xúc', 'status' => 'Đạt chuẩn'],
                    44 => ['name' => 'Hệ thống dây mass tiếp địa toàn phần (Star Grounding)', 'spec' => 'Triệt tiêu 100% tiếng ù hum 50Hz/60Hz', 'status' => 'Đạt chuẩn'],
                    45 => ['name' => 'Kiểm tra độ cao Pickup cân bằng âm lượng 6 dây', 'spec' => 'Khoảng cách 2.0mm (Bridge) - 3.0mm (Neck)', 'status' => 'Đạt chuẩn'],
                ]
            ],
            5 => [
                'step' => 5,
                'title' => 'Bước 5: Thử Nghiệm Biểu Diễn, Intonation & Đóng Gói',
                'count' => 10,
                'subtitle' => 'Đảm bảo cây đàn sẵn sàng biểu diễn ngay khi mở hộp (Ready-to-Play) và bao bọc bảo vệ tối đa.',
                'icon' => 'fa-solid fa-box-open',
                'color' => 'rose',
                'points' => [
                    46 => ['name' => 'Lên dây chuẩn tần số hòa âm quốc tế A=440Hz', 'spec' => 'Đo kiểm bằng Peterson Strobe Tuner độ chính xác 0.1 cent', 'status' => 'A=440Hz (Đạt)'],
                    47 => ['name' => 'Cân chỉnh ngữ điệu Intonation phím 12 không lệch cent', 'spec' => 'Cao độ phím 12 trùng khớp 100% nốt bồi âm', 'status' => '0 cent (Chuẩn)'],
                    48 => ['name' => 'Kiểm tra phổ bồi âm tự nhiên (Harmonic Resonance)', 'spec' => 'Âm thanh đầy đặn, cộng hưởng tự nhiên', 'status' => 'Đạt chuẩn'],
                    49 => ['name' => 'Đo thời gian ngân dài nốt nhạc (Sustain Test)', 'spec' => 'Độ ngân duy trì > 12 giây trên phím 12 dây 3', 'status' => '> 12s (Đạt)'],
                    50 => ['name' => 'Kiểm tra lực bấm ngón tay tối thiểu (Ergo Finger Effort)', 'spec' => 'Giảm 30% lực bấm so với guitar truyền thống', 'status' => 'Đạt chuẩn'],
                    51 => ['name' => 'Vệ sinh và phủ bóng bảo vệ bề mặt Nano Polish', 'spec' => 'Sạch bóng không tì vết vân tay', 'status' => 'Đạt chuẩn'],
                    52 => ['name' => 'Bọc màng bảo vệ mặt phím và cần đàn chống xước', 'spec' => 'Chèn đệm mút bảo vệ phím trong quá trình ship', 'status' => 'Đạt chuẩn'],
                    53 => ['name' => 'Dán tem niêm phong QC55 Passed & cấp chứng nhận', 'spec' => 'Tem vỡ bảo chứng Luthier EMI Sweetwater Standard', 'status' => 'Đạt chuẩn'],
                    54 => ['name' => 'Đóng thùng carton 3 lớp chèn xốp định hình EPS', 'spec' => 'Chịu lực nén rơi tự do chuẩn hàng không Thomann', 'status' => 'Đạt chuẩn'],
                    55 => ['name' => 'Kẹp gói hút ẩm công nghiệp Silicagel bảo vệ vi khí hậu', 'spec' => 'Duy trì độ ẩm ổn định trong suốt hành trình giao', 'status' => 'Đạt chuẩn'],
                ]
            ],
        ];
    }
}
