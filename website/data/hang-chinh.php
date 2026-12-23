<?php
/**
 * SẢN PHẨM 3 HÃNG CHỦ LỰC: DOBOT – FAIRINO – SMARTMORE
 * --------------------------------------------------------------
 * File này dùng chung cho cả tiếng Việt và tiếng Anh: tr('Tiếng Việt', 'English').
 * Dụng cụ gia công (dao phay, mũi khoan…) vẫn nằm ở catalog.php / catalog.en.php.
 *
 * Thêm sản phẩm: copy một khối [...] trong 'products', sửa 'name', 'desc', 'image', 'specs'.
 *   'image' = tên file trong assets/img/products/ (nên 480x360, .webp / .jpg / .png).
 *             Bỏ trống thì website tự hiện biểu tượng của nhóm.
 *             Có ảnh lớn cùng tên trong assets/img/products/lg/ (960x720) thì trang chi tiết dùng ảnh đó.
 *   'specs' = thông số chính. Ba dòng đầu hiện trên thẻ sản phẩm, đủ các dòng hiện ở trang chi tiết.
 *   'more'  = thông số thêm, chỉ hiện ở trang chi tiết (không bắt buộc).
 *   'type'  = robot | vision | edu | tool: chọn danh sách "gửi kèm khi hỏi giá" ở trang chi tiết.
 * 'chon' => true ở nhóm: robot trong nhóm xuất hiện ở bảng chọn theo tải trọng và tầm với
 *             (trang ung-dung.php), tự đọc từ dòng "Tải trọng" và "Tầm với".
 *
 * Nguồn thông số (tra cứu 12/2026):
 *   Dobot     – trang sản phẩm tại www.dobot-robots.com
 *   FAIRINO   – FAIRINO Product Catalogue EV1.3 và www.fairino.com
 *   SmartMore – trang sản phẩm tại global.smartmore.com, tờ rơi VS800
 */

// Tên các dòng thông số hay dùng
$TAI    = tr('Tải trọng', 'Payload');
$TAM    = tr('Tầm với', 'Reach');
$LAP    = tr('Độ lặp lại', 'Repeatability');
$NANG   = tr('Trọng lượng', 'Weight');
$TRUC   = tr('Số trục', 'Axes');
$IP     = tr('Cấp bảo vệ', 'Protection');
$TOCDO  = tr('Tốc độ đầu công cụ', 'TCP speed');
$CB     = tr('Cảm biến', 'Sensor');
$KC     = tr('Khoảng cách đọc', 'Reading distance');
$GIAOTIEP = tr('Giao tiếp', 'Interfaces');
$CS     = tr('Chiếu sáng', 'Lighting');
$CHIU_NUOC = tr('IP54 (tuỳ chọn IP65)', 'IP54 (IP65 optional)');
$toiDa  = fn(string $rated, string $max): string => $rated . tr(' (tối đa ', ' (max ') . $max . ')';

// Thông số thêm, chỉ hiện ở trang chi tiết sản phẩm
$KHOP      = tr('Phạm vi khớp', 'Joint range');
$TOC_KHOP  = tr('Tốc độ khớp', 'Joint speed');
$LAP_DAT   = tr('Kiểu lắp', 'Mounting');
$NHIET_DO  = tr('Nhiệt độ làm việc', 'Operating temperature');
$CONG_SUAT = tr('Công suất tiêu thụ', 'Power consumption');
$DO_ON     = tr('Độ ồn', 'Noise');
$NGUON     = tr('Nguồn điện', 'Power supply');
$PHAN_MEM  = tr('Phần mềm', 'Software');
$CAP       = tr('Cáp tới tủ điều khiển', 'Cable to controller');
$IO        = tr('I/O đầu công cụ', 'Tool I/O');
$DE        = tr('Kích thước đế', 'Base size');
$MOI_HUONG = tr('Mọi hướng', 'Any orientation');
$DE_BAN    = tr('Để bàn', 'Desktop');
$khop3     = fn(string $j3): string => 'J3 ' . $j3 . tr('; các khớp khác ±360°', '; other joints ±360°');
// Dobot CRA và CRAS: tốc độ, góc khớp J3, công suất
$cra = fn(string $v, string $j3, string $w, string $cap = '5 m'): array => [
    $TRUC => '6', $TOCDO => tr('tối đa ', 'max ') . $v, $KHOP => $khop3($j3), $LAP_DAT => $MOI_HUONG,
    $CONG_SUAT => $w, $NHIET_DO => '0 – 50 °C', $CAP => $cap];
$cras = fn(string $j3, string $w): array => [
    $TRUC => '6', 'SafeSkin' => tr('cảm nhận vật ở khoảng 5 – 15 cm', 'senses objects at 5 – 15 cm'), $TOCDO => tr('tối đa 2 m/s', 'max 2 m/s'),
    $KHOP => $khop3($j3), $GIAOTIEP => 'TCP/IP, Modbus, Wi-Fi', $CONG_SUAT => $w, $NHIET_DO => '0 – 50 °C'];
// FAIRINO: tốc độ, đường kính đế, công suất trung bình; $tu = có tủ điều khiển rời
$fr = fn(string $v, string $de, string $w, bool $tu = true, string $on = '< 65 dB', string $nhiet = '0 – 45 °C'): array => [
    $TRUC => '6', $TOCDO => $v, $LAP_DAT => $MOI_HUONG, $DE => 'Ø' . $de, $IO => '2 DI, 2 DO, 1 AI, 1 AO (24 V / 1.5 A)',
    $CONG_SUAT => tr('trung bình ', 'average ') . $w, $DO_ON => $on, $NHIET_DO => $nhiet,
] + ($tu ? [
    $GIAOTIEP => tr('TCP/IP, Modbus TCP/RTU; tuỳ chọn PROFINET, EtherNet/IP, EtherCAT, CC-Link IE', 'TCP/IP, Modbus TCP/RTU; optional PROFINET, EtherNet/IP, EtherCAT, CC-Link IE'),
    tr('Lập trình', 'Programming') => 'Web App, C#, C++, Python, ROS / ROS2'] : []);

return [
    /* ======================= DOBOT ======================= */
    'dobot-cra' => [
        'group' => 'dobot', 'chon' => true,
        'name'  => tr('Cobot công nghiệp CRA', 'CRA Industrial Cobots'),
        'icon'  => 'robot',
        'intro' => tr('Dòng cobot 6 trục chủ lực của Dobot, tải trọng 3 – 30 kg, cho cấp phôi máy CNC, lắp ráp, đóng gói và xếp pallet.',
                      "Dobot's core 6-axis cobot line, 3 – 30 kg payload, for CNC machine tending, assembly, packaging and palletizing."),
        'products' => [
            ['name' => 'Dobot CR3A', 'image' => 'dobot-cr3a.webp', 'desc' => tr('Cobot nhỏ gọn cho lắp ráp linh kiện, kiểm tra và thao tác trong không gian hẹp.', 'Compact cobot for component assembly, inspection and work in tight spaces.'),
             'specs' => [$TAI => '3 kg', $TAM => '620 mm', $LAP => '±0.02 mm', $NANG => '16.5 kg', $IP => 'IP54'],
             'more' => $cra('3 m/s', '±155°', '120 W')],
            ['name' => 'Dobot CR5A', 'image' => 'dobot-cr5a.webp', 'desc' => tr('Tải 5 kg, phù hợp gắp đặt, siết vít, cấp phôi chi tiết nhỏ.', '5 kg payload for pick and place, screwdriving and tending of small parts.'),
             'specs' => [$TAI => '5 kg', $TAM => '900 mm', $LAP => '±0.02 mm', $NANG => '25 kg', $IP => 'IP54'],
             'more' => $cra('4 m/s', '±160°', '150 W')],
            ['name' => 'Dobot CR7A', 'image' => 'dobot-cr7a.webp', 'desc' => tr('Tải 7 kg trên thân máy gọn, cho cấp phôi và lắp ráp.', '7 kg payload in a compact body for machine tending and assembly.'),
             'specs' => [$TAI => '7 kg', $TAM => '800 mm', $NANG => '24.5 kg', $IP => 'IP54'],
             'more' => $cra('4 m/s', '±160°', '150 W')],
            ['name' => 'Dobot CR6AL', 'image' => 'dobot-cr6al.webp', 'desc' => tr('Phiên bản tay dài 1.800 mm, cho hàn, phun keo và chi tiết khổ lớn.', 'Long-arm version with 1,800 mm reach for welding, dispensing and large parts.'),
             'specs' => [$TAI => '6 kg', $TAM => '1800 mm', $NANG => '41.5 kg', $IP => 'IP54'],
             'more' => $cra('5 m/s', '±170°', '350 W')],
            ['name' => 'Dobot CR10A', 'image' => 'dobot-cr10a.webp', 'desc' => tr('Cân bằng giữa tải trọng và tầm với, dùng cho cấp phôi CNC và đóng gói.', 'Balances payload and reach for CNC machine tending and packaging.'),
             'specs' => [$TAI => '10 kg', $TAM => '1300 mm', $LAP => '±0.03 mm', $NANG => '40 kg', $IP => 'IP54'],
             'more' => $cra('5 m/s', '±160°', '350 W')],
            ['name' => 'Dobot CR12A', 'image' => 'dobot-cr12a.webp', 'desc' => tr('Tải 12 kg cho gắp đặt, cấp phôi và đóng thùng.', '12 kg payload for handling, machine tending and case packing.'),
             'specs' => [$TAI => '12 kg', $TAM => '1200 mm', $LAP => '±0.03 mm', $NANG => '39.5 kg', $IP => 'IP54'],
             'more' => $cra('5 m/s', '±160°', '350 W')],
            ['name' => 'Dobot CR16A', 'image' => 'dobot-cr16a.webp', 'desc' => tr('Tải 16 kg cho cấp phôi chi tiết nặng.', '16 kg payload for tending heavier workpieces.'),
             'specs' => [$TAI => '16 kg', $TAM => '1000 mm', $LAP => '±0.03 mm', $NANG => '40 kg', $IP => 'IP54'],
             'more' => $cra('4 m/s', '±160°', '350 W')],
            ['name' => 'Dobot CR16AL', 'image' => 'dobot-cr16al.webp', 'desc' => tr('CR16A phiên bản tay dài, tầm với 1.300 mm.', 'Long-arm version of the CR16A with 1,300 mm reach.'),
             'specs' => [$TAI => '16 kg', $TAM => '1300 mm', $LAP => '±0.04 mm', $NANG => '40 kg', $IP => 'IP54'],
             'more' => $cra('4 m/s', '±160°', '350 W')],
            ['name' => 'Dobot CR20A', 'image' => 'dobot-cr20a.webp', 'desc' => tr('Tải 20 kg, tầm với 1.700 mm, thích hợp xếp pallet và bốc xếp cuối chuyền.', '20 kg payload and 1,700 mm reach for palletizing and end-of-line handling.'),
             'specs' => [$TAI => '20 kg', $TAM => '1700 mm', $LAP => '±0.05 mm', $NANG => '73 kg', $IP => 'IP54'],
             'more' => [$TRUC => '6', $IO => '2 DI, 2 DO, RS485 / AI', $CONG_SUAT => '500 W', $DO_ON => '≤ 70 dB', $NHIET_DO => '0 – 50 °C', $CAP => '6 m']],
            ['name' => 'Dobot CR30A', 'image' => 'dobot-cr30a.webp', 'desc' => tr('Tải lớn nhất dòng CRA, cho vật nặng và cụm tay gắp nhiều đầu.', 'Highest payload in the CRA line, for heavy parts and multi-head grippers.'),
             'specs' => [$TAI => '30 kg', $TAM => '1305 mm', $LAP => '±0.05 mm', $NANG => '70 kg'],
             'more' => $cra('4 m/s', '±160°', '500 W', '6 m')],
        ],
    ],
    'dobot-chuyen-dung' => [
        'group' => 'dobot', 'chon' => true,
        'name'  => tr('Cobot hiệu suất cao & chuyên dụng', 'High-Performance & Special Cobots'),
        'icon'  => 'robot',
        'intro' => tr('Cobot tốc độ cao, tải nặng, cảm biến an toàn không tiếp xúc, điều khiển lực và chống nước IP68.',
                      'High-speed, heavy-payload, contactless-safety, force-controlled and IP68 waterproof cobots.'),
        'products' => [
            ['name' => 'Dobot CR 30H', 'image' => 'dobot-cr30h.webp', 'desc' => tr('Cobot tải 30 kg tốc độ cao cho xếp pallet và bốc xếp. Có bản CR 30HT (cảm biến lực) và CR 30H-Food (thực phẩm).', 'High-speed 30 kg cobot for palletizing and handling. CR 30HT (torque sensor) and CR 30H-Food versions available.'),
             'specs' => [$TAI => '30 kg', $TAM => '1800 mm', $LAP => '±0.05 mm', $NANG => '100 – 102 kg', $TOCDO => tr('tối đa 6 m/s', 'max 6 m/s')],
             'more' => [$TRUC => '6', $KHOP => $khop3('±163°'), $TOC_KHOP => 'J1–J2 150°/s, J3 200°/s, J4–J6 300°/s', $LAP_DAT => $MOI_HUONG,
              $GIAOTIEP => 'TCP/IP, Modbus TCP/RTU, EtherNet/IP, PROFINET', $CONG_SUAT => tr('thông thường 500 W, tối đa 2500 W', '500 W typical, 2500 W max'), $DO_ON => '70 dB(A)', $NHIET_DO => '0 – 50 °C', $CAP => '6 m']],
            ['name' => 'Dobot PULSA 7 / PULSA 12', 'image' => 'dobot-pulsa.webp', 'desc' => tr('Cobot công nghiệp tốc độ rất cao, đi dây trong thân, chống bụi nước IP67.', 'Very fast industrial cobot with internal cabling and IP67 protection.'),
             'specs' => [$TAI => '7 / 12 kg', $TAM => '910 / 1450 mm', $LAP => '±0.02 / ±0.03 mm', $NANG => '44 / 125 kg', $IP => 'IP67'],
             'more' => [$TRUC => '6', tr('Tốc độ khớp J6', 'J6 joint speed') => '790 / 735 °/s', $LAP_DAT => $MOI_HUONG, $GIAOTIEP => 'TCP/IP, Modbus, EtherNet/IP, PROFINET', $NHIET_DO => '0 – 50 °C', $CAP => tr('5 m (tuỳ chọn 10 / 15 / 20 m)', '5 m (10 / 15 / 20 m optional)')]],
            ['name' => 'Dobot CRH (CR7HT / CR12HT)', 'image' => 'dobot-crh.webp', 'desc' => tr('Thân nhẹ, nhịp máy nhanh cho dây chuyền yêu cầu năng suất cao.', 'Light body and fast cycle times for demanding production lines.'),
             'specs' => [$TAI => '7.5 / 12 kg', $LAP => '±0.02 / ±0.03 mm', $NANG => '22.4 / 34.6 kg', $TOCDO => tr('tức thời tới 7 m/s', 'up to 7 m/s instantaneous')],
             'more' => [tr('Tốc độ khớp J6', 'J6 joint speed') => '450 °/s', tr('Tần số điều khiển', 'Control refresh rate') => '1000 Hz', tr('Chứng nhận an toàn', 'Safety certification') => 'TÜV, ISO 10218-1:2025']],
            ['name' => 'Dobot CR3AS SafeSkin', 'image' => 'dobot-cr3as.webp', 'desc' => tr('Lớp vỏ SafeSkin phát hiện người đến gần và dừng trước khi va chạm.', 'SafeSkin cover senses people nearby and stops before contact.'),
             'specs' => [$TAI => '3 kg', $TAM => '620 mm', $LAP => '±0.02 mm', $NANG => '16.5 kg', $IP => 'IP54'],
             'more' => $cras('±155°', '120 W')],
            ['name' => 'Dobot CR5AS SafeSkin', 'image' => 'dobot-cr5as.webp', 'desc' => tr('Cobot 5 kg có SafeSkin, làm việc cạnh người mà ít cần rào chắn.', '5 kg cobot with SafeSkin for working next to people with less fencing.'),
             'specs' => [$TAI => '5 kg', $TAM => '900 mm', $LAP => '±0.02 mm', $NANG => '25 kg', $IP => 'IP54'],
             'more' => $cras('±160°', '150 W')],
            ['name' => 'Dobot CR10AS SafeSkin', 'image' => 'dobot-cr10as.webp', 'desc' => tr('Cobot 10 kg có SafeSkin cho cấp phôi và đóng gói cạnh công nhân.', '10 kg cobot with SafeSkin for tending and packing alongside operators.'),
             'specs' => [$TAI => '10 kg', $TAM => '1300 mm', $LAP => '±0.03 mm', $NANG => '40 kg', $IP => 'IP54'],
             'more' => $cras('±160°', '350 W')],
            ['name' => 'Dobot CRAF (CR5AF / CR10AF / CR20AF)', 'image' => 'dobot-craf.webp', 'desc' => tr('Tích hợp cảm biến lực cho mài, đánh bóng và lắp ráp chính xác.', 'Built-in force sensing for grinding, polishing and precision assembly.'),
             'specs' => [$TAI => '5 / 10 / 20 kg', $TAM => '900 / 1300 / 1700 mm', $LAP => '±0.02 / ±0.03 / ±0.05 mm']],
            ['name' => 'Dobot CRA-IP68 (CR5AP / CR10AP / CR20AP)', 'image' => 'dobot-cra-ip68.webp', 'desc' => tr('Chống nước, bụi và dầu cho môi trường gia công ướt, nhiều bụi.', 'Water, dust and oil resistant for wet or dusty machining environments.'),
             'specs' => [$TAI => '5 / 10 / 20 kg', $TAM => '900 / 1300 / 1700 mm', $IP => 'IP68']],
        ],
    ],
    'dobot-de-ban' => [
        'group' => 'dobot', 'chon' => true,
        'name'  => tr('Cobot nhẹ & robot để bàn', 'Lightweight & Desktop Robots'),
        'icon'  => 'robot',
        'intro' => tr('Nova, MG400 và M1 Pro: nhỏ gọn, dễ bố trí cho xưởng nhỏ, bàn thao tác và cửa hàng dịch vụ.',
                      'Nova, MG400 and M1 Pro: compact robots that fit small workshops, workbenches and service counters.'),
        'products' => [
            ['name' => 'Dobot MG400', 'image' => 'dobot-mg400.webp', 'desc' => tr('Robot 4 trục để bàn cho gắp đặt, kiểm tra và sản xuất loạt nhỏ.', '4-axis desktop robot for pick and place, testing and small-batch production.'),
             'specs' => [$TAI => $toiDa('500 g', '750 g'), $TAM => '440 mm', $LAP => '±0.05 mm', $TRUC => '4'],
             'more' => [$NANG => '8 kg', $KHOP => 'J1 ±160°, J2 -25° – 85°, J3 -25° – 105°, J4 ±360°', $TOC_KHOP => '300 °/s', $DE => '190 × 190 mm', $GIAOTIEP => 'TCP/IP, Modbus TCP', $CONG_SUAT => '150 W', $LAP_DAT => $DE_BAN, $NHIET_DO => '0 – 40 °C']],
            ['name' => 'Dobot M1 Pro (SCARA)', 'image' => 'dobot-m1-pro.webp', 'desc' => tr('Robot SCARA dạy bằng tay, cho lắp ráp, gắp đặt và hàn linh kiện.', 'SCARA robot with hand-guided teaching for assembly, pick and place and soldering.'),
             'specs' => [$TAI => '1.5 kg', $TAM => '400 mm', $LAP => '±0.02 mm', $NANG => '15.7 kg'],
             'more' => [$TRUC => '4', $KHOP => 'J1 ±85°, J2 ±130°, J3 5 – 245 mm, J4 ±360°', $TOC_KHOP => 'J1–J2 180 °/s, J3 1000 mm/s, J4 1000 °/s', $GIAOTIEP => 'TCP/IP, Modbus TCP, Modbus RTU', $NGUON => '100 – 240 V AC']],
            ['name' => 'Dobot Nova 2', 'image' => 'dobot-nova2.webp', 'desc' => tr('Cobot nhẹ 11 kg cho pha chế, bán lẻ, phòng thí nghiệm.', 'Light 11 kg cobot for beverage service, retail and laboratories.'),
             'specs' => [$TAI => '2 kg', $TAM => '625 mm', $LAP => '±0.05 mm', $NANG => '11 kg', $IP => 'IP54'],
             'more' => [$TRUC => '6', $TOCDO => '1.6 m/s', $KHOP => 'J2 ±180°, ' . $khop3('±156°'), $LAP_DAT => $MOI_HUONG, tr('Tủ điều khiển', 'Controller') => '200 × 120 × 55 mm, 1.3 kg',
              $CONG_SUAT => tr('thông thường 100 W, tối đa 250 W', '100 W typical, 250 W max'), $DO_ON => '65 dB(A)', $NHIET_DO => '0 – 50 °C', $CAP => '3 m']],
            ['name' => 'Dobot Nova 5', 'image' => 'dobot-nova5.webp', 'desc' => tr('Cobot nhẹ tải 5 kg cho dịch vụ và công đoạn thao tác nhẹ.', 'Light cobot with 5 kg payload for services and light handling.'),
             'specs' => [$TAI => '5 kg', $TAM => '850 mm', $LAP => '±0.05 mm', $NANG => '14 kg', $IP => 'IP54'],
             'more' => [$TRUC => '6', $TOCDO => '2 m/s', $KHOP => 'J2 ±180°, ' . $khop3('±160°'), $LAP_DAT => $MOI_HUONG, tr('Tủ điều khiển', 'Controller') => '200 × 120 × 55 mm, 1.3 kg',
              $CONG_SUAT => tr('thông thường 230 W, tối đa 770 W', '230 W typical, 770 W max'), $DO_ON => '70 dB(A)', $NHIET_DO => '0 – 50 °C', $CAP => '3 m']],
        ],
    ],
    'dobot-giao-duc' => [
        'group' => 'dobot', 'type' => 'edu',
        'name'  => tr('Robot giáo dục Magician', 'Magician Education Robots'),
        'icon'  => 'robot',
        'intro' => tr('Robot để bàn cho trường học, trung tâm đào tạo nghề và phòng nghiên cứu.',
                      'Desktop robots for schools, vocational training centers and research labs.'),
        'products' => [
            ['name' => 'Dobot Magician E6', 'image' => 'dobot-magician-e6.webp', 'desc' => tr('Cobot 6 trục để bàn cho đào tạo và nghiên cứu robot.', '6-axis desktop cobot for robotics training and research.'),
             'specs' => [$TAI => '750 g', $TAM => '450 mm', $LAP => '±0.1 mm', $NANG => '≤ 7.2 kg', $TRUC => '6'],
             'more' => [$TOCDO => '0.5 m/s', $TOC_KHOP => '120 °/s', $GIAOTIEP => 'TCP/IP, Modbus TCP', tr('I/O ở đế', 'Base I/O') => '16 DI, 16 DO', $PHAN_MEM => 'DobotStudio Pro', $IP => 'IP20', $CONG_SUAT => '130 W', $LAP_DAT => $DE_BAN, $NHIET_DO => '0 – 40 °C']],
            ['name' => 'Dobot Magician', 'image' => 'dobot-magician.webp', 'desc' => tr('Robot 4 trục đa năng: gắp đặt, viết vẽ, in 3D, khắc laser.', 'Versatile 4-axis robot: pick and place, drawing, 3D printing, laser engraving.'),
             'specs' => [$TAI => '500 g', $TAM => '320 mm', $LAP => '±0.2 mm', $NANG => '3.4 kg', $TRUC => '4'],
             'more' => [$GIAOTIEP => tr('USB (tuỳ chọn Wi-Fi, Bluetooth)', 'USB (Wi-Fi, Bluetooth optional)'), $PHAN_MEM => 'DobotLab, DobotStudio', tr('Khổ in 3D', '3D print size') => '150 × 150 × 150 mm', $DE => '158 × 158 mm', $CONG_SUAT => tr('tối đa 78 W', 'max 78 W'), $LAP_DAT => $DE_BAN]],
            ['name' => 'Dobot Magician Lite', 'image' => 'dobot-magician-lite.webp', 'desc' => tr('Robot nhỏ gọn cho lớp học STEM phổ thông.', 'Compact robot for K-12 STEM classrooms.'),
             'specs' => [$TAI => '250 g', $TAM => '340 mm', $LAP => '±0.2 mm', $NANG => '2.4 kg', $TRUC => '4'],
             'more' => [$GIAOTIEP => 'USB', $PHAN_MEM => 'DobotLab, DobotStudio', $DE => '146 × 146 mm', $CONG_SUAT => tr('tối đa 60 W', 'max 60 W'), $LAP_DAT => $DE_BAN]],
            ['name' => 'Dobot Magician Go', 'image' => 'dobot-magician-go.webp', 'desc' => tr('Xe di chuyển đa hướng mang robot Magician Lite.', 'Omnidirectional mobile platform that carries the Magician Lite.'),
             'specs' => [tr('Bánh xe', 'Wheels') => tr('Mecanum, đi mọi hướng', 'Mecanum, any direction'), 'Camera' => tr('2 camera AI', '2 AI cameras'), tr('Dùng cùng', 'Works with') => 'Magician Lite']],
            ['name' => 'Dobot Robot Vision Kit', 'image' => 'dobot-vision-kit.webp', 'desc' => tr('Bộ camera và phần mềm thực hành định vị, đo và nhận dạng.', 'Camera and software kit for practising positioning, measuring and recognition.'),
             'specs' => [tr('Dùng cùng', 'Works with') => 'Magician, M1', tr('Chuẩn camera', 'Camera standards') => 'GigE Vision, USB3 Vision'],
             'more' => ['Camera' => tr('5 MP, màu, USB 3.0', '5 MP, color, USB 3.0'), tr('Ống kính', 'Lens') => tr('Ngàm C, 12 mm', 'C mount, 12 mm'), $CS => tr('Vòng 48 LED trắng', 'Ring of 48 white LEDs')], 'type' => 'vision'],
        ],
    ],
    'dobot-ai' => [
        'group' => 'dobot',
        'name'  => tr('Robot AI, hình người & camera', 'AI Robots, Humanoids & Camera'),
        'icon'  => 'robot',
        'intro' => tr('Tay máy 7 trục, robot hình người, hệ thu thập dữ liệu AI và camera thông minh gắn robot.',
                      '7-axis arm, humanoid robots, AI data collection system and robot-mounted smart camera.'),
        'products' => [
            ['name' => 'Dobot VX500 Smart Camera', 'image' => 'dobot-vx500.webp', 'desc' => tr('Camera thông minh gắn đầu robot, giúp gắp đúng vị trí và góc nghiêng.', 'Robot-mounted smart camera for picking at the right position and tilt.'),
             'specs' => [$CB => '5 MP', $CS => tr('LED tích hợp', 'Built-in LED'), tr('Chức năng', 'Functions') => tr('Định vị 2.5D, đọc mã, đọc ký tự, đo', '2.5D positioning, code reading, OCR, measuring')],
             'more' => [tr('Độ phân giải', 'Resolution') => '2368 × 1760', tr('Kích thước cảm biến', 'Sensor size') => '1/1.7"', tr('Ảnh', 'Image') => tr('Đen trắng', 'Mono'), tr('Ống kính', 'Lens') => tr('M12, tiêu cự 12.4 mm', 'M12, 12.4 mm focal length')], 'type' => 'vision'],
            ['name' => 'Dobot VEGA 7', 'image' => 'dobot-vega7.webp', 'desc' => tr('Tay máy 7 trục có cảm biến lực ở mọi khớp, cho robot hai tay và nghiên cứu AI.', '7-axis arm with torque sensors in every joint for dual-arm robots and AI research.'),
             'specs' => [$TAI => '7 kg', $TAM => '725 mm', $LAP => '±0.03 mm', $NANG => '12 kg', $IP => 'IP54'],
             'more' => [$TRUC => '7', tr('Độ chính xác lực', 'Force accuracy') => '≤ 0.15 N; ≤ 0.05 N·m', $TOC_KHOP => 'J1–J2 180 °/s, J3–J7 225 °/s', $GIAOTIEP => 'EtherCAT', $NGUON => '30 – 67 V DC']],
            ['name' => 'Dobot X-Trainer', 'image' => 'dobot-x-trainer.webp', 'desc' => tr('Hệ hai tay robot để thu thập dữ liệu và huấn luyện AI thao tác.', 'Dual-arm system for collecting data and training manipulation AI.'),
             'specs' => [tr('Ứng dụng', 'Applications') => tr('Học bắt chước, nghiên cứu, thi đấu', 'Imitation learning, research, competitions')], 'type' => 'edu'],
            ['name' => 'Dobot ATOM', 'image' => 'dobot-atom.webp', 'desc' => tr('Robot hình người cỡ lớn cho thao tác khéo léo trong nhà máy và dịch vụ.', 'Full-size humanoid robot for dexterous work in factories and services.'),
             'specs' => [tr('Bậc tự do thân trên', 'Upper-body DoF') => '28', tr('Chiều cao làm việc', 'Workstation height') => '700 – 1000 mm']],
            ['name' => 'Dobot LUMO', 'image' => 'dobot-lumo.webp', 'desc' => tr('Robot hình người cỡ nhỏ, tương tác giọng nói cho giáo dục và trưng bày.', 'Smaller interactive humanoid for education, research and showrooms.'),
             'specs' => [tr('Chiều cao', 'Height') => '1240 mm', $NANG => '≈ 40.5 – 41 kg', tr('Bậc tự do', 'DoF') => '30', tr('Thời gian chạy', 'Runtime') => tr('≈ 2 giờ', '≈ 2 h')],
             'more' => [tr('Tầm với mỗi tay', 'Reach per arm') => '596 mm', tr('Tải mỗi tay', 'Payload per arm') => tr('≤ 2 kg trong toàn vùng làm việc', '≤ 2 kg across the workspace'), tr('Kết nối', 'Connectivity') => 'Wi-Fi 6, Bluetooth 5.2', $NHIET_DO => '0 – 40 °C'], 'type' => 'edu'],
        ],
    ],

    /* ======================= FAIRINO ======================= */
    'fairino-3-5kg' => [
        'group' => 'fairino', 'chon' => true,
        'name'  => tr('Cobot FAIRINO 3 – 5 kg', 'FAIRINO Cobots 3 – 5 kg'),
        'icon'  => 'robot',
        'intro' => tr('Cobot 6 trục FR3 và FR5 cho lắp ráp, gắp đặt, kiểm tra, hàn và cấp phôi chi tiết nhỏ.',
                      '6-axis FR3 and FR5 cobots for assembly, pick and place, inspection, welding and small-part tending.'),
        'products' => [
            ['name' => 'FAIRINO FR3', 'image' => 'fairino-fr3.webp', 'desc' => tr('Cobot nhỏ, độ lặp lại cao cho lắp ráp và kiểm tra.', 'Small, highly repeatable cobot for assembly and inspection.'),
             'specs' => [$TAI => $toiDa('3 kg', '5 kg'), $TAM => '622 mm', $LAP => '±0.02 mm', $NANG => '≈ 15 kg', $IP => $CHIU_NUOC],
             'more' => $fr('1 m/s', '128 mm', '220 W')],
            ['name' => 'FAIRINO FR3-C', 'image' => 'fairino-fr3-c.webp', 'desc' => tr('Tủ điều khiển nằm trong đế robot, tiết kiệm chỗ lắp.', 'Controller built into the robot base to save space.'),
             'specs' => [$TAI => $toiDa('3 kg', '5 kg'), $TAM => '622 mm', $LAP => '±0.05 mm', $NANG => '≈ 10 kg', $IP => 'IP54'],
             'more' => $fr('1 m/s', '125 mm', '200 W', false)],
            ['name' => 'FAIRINO FR3-WMS', 'image' => 'fairino-fr3-wms.webp', 'desc' => tr('Bản thân nhẹ khoảng 10,5 kg, dễ lắp lên xe hoặc bàn máy.', 'Light body of about 10.5 kg, easy to mount on carts or machines.'),
             'specs' => [$TAI => '3 kg', $TAM => '622 mm', $LAP => '±0.02 mm', $NANG => '≈ 10.5 kg', $IP => $CHIU_NUOC],
             'more' => $fr('1 m/s', '128 mm', '90 W')],
            ['name' => 'FAIRINO FR3-WML', 'image' => 'fairino-fr3-wml.webp', 'desc' => tr('Thân nhẹ, tay dài 922 mm.', 'Light body with a longer 922 mm reach.'),
             'specs' => [$TAI => '3 kg', $TAM => '922 mm', $LAP => '±0.05 mm', $NANG => '≈ 11.25 kg', $IP => $CHIU_NUOC],
             'more' => $fr('1 m/s', '128 mm', '140 W')],
            ['name' => 'FAIRINO FR5', 'image' => 'fairino-fr5.webp', 'desc' => tr('Cobot đa dụng cho cấp phôi, hàn, siết vít và đóng gói.', 'All-round cobot for machine tending, welding, screwdriving and packing.'),
             'specs' => [$TAI => $toiDa('5 kg', '7 kg'), $TAM => '922 mm', $LAP => '±0.02 mm', $NANG => '≈ 22 kg', $IP => $CHIU_NUOC],
             'more' => $fr('1 m/s', '149 mm', '260 W')],
            ['name' => 'FAIRINO FR5-C', 'image' => 'fairino-fr5-c.webp', 'desc' => tr('Tủ điều khiển trong đế, thân nhẹ khoảng 11,8 kg.', 'Controller in the base, light body of about 11.8 kg.'),
             'specs' => [$TAI => $toiDa('4 kg', '5 kg'), $TAM => '922 mm', $LAP => '±0.05 mm', $NANG => '≈ 11.8 kg', $IP => 'IP54'],
             'more' => $fr('1 m/s', '125 mm', '190 W', false)],
            ['name' => 'FAIRINO FR5-WML', 'image' => 'fairino-fr5-wml.webp', 'desc' => tr('Tay rất dài 1.900 mm, cho hàn và chi tiết khổ lớn.', 'Extra-long 1,900 mm reach for welding and large parts.'),
             'specs' => [$TAI => '5 kg', $TAM => '1900 mm', $LAP => '±0.1 mm', $NANG => '≤ 45 kg', $IP => $CHIU_NUOC],
             'more' => $fr('2 m/s', '190 mm', '270 W', true, '< 65 dB', '-20 – 45 °C')],
        ],
    ],
    'fairino-10-30kg' => [
        'group' => 'fairino', 'chon' => true,
        'name'  => tr('Cobot FAIRINO 10 – 30 kg', 'FAIRINO Cobots 10 – 30 kg'),
        'icon'  => 'robot',
        'intro' => tr('FR10, FR16, FR20 và FR30 cho cấp phôi máy CNC, bốc xếp và xếp pallet.',
                      'FR10, FR16, FR20 and FR30 for CNC machine tending, handling and palletizing.'),
        'products' => [
            ['name' => 'FAIRINO FR10', 'image' => 'fairino-fr10.webp', 'desc' => tr('Tầm với 1.400 mm cho cấp phôi CNC, hàn và đóng gói.', '1,400 mm reach for CNC tending, welding and packing.'),
             'specs' => [$TAI => $toiDa('10 kg', '14 kg'), $TAM => '1400 mm', $LAP => '±0.05 mm', $NANG => '≈ 40 kg', $IP => $CHIU_NUOC],
             'more' => $fr('1.5 m/s', '190 mm', '300 W')],
            ['name' => 'FAIRINO FR16', 'image' => 'fairino-fr16.webp', 'desc' => tr('Tải 16 kg, độ lặp lại ±0.03 mm cho chi tiết nặng cần chính xác.', '16 kg payload with ±0.03 mm repeatability for heavy precision parts.'),
             'specs' => [$TAI => $toiDa('16 kg', '20 kg'), $TAM => '1034 mm', $LAP => '±0.03 mm', $NANG => '≈ 40 kg', $IP => $CHIU_NUOC],
             'more' => $fr('1 m/s', '190 mm', '310 W')],
            ['name' => 'FAIRINO FR20', 'image' => 'fairino-fr20.webp', 'desc' => tr('Tay dài 1.854 mm, thích hợp xếp pallet và bốc thùng.', '1,854 mm reach, well suited to palletizing and case handling.'),
             'specs' => [$TAI => $toiDa('20 kg', '25 kg'), $TAM => '1854 mm', $LAP => '±0.1 mm', $NANG => '≈ 85 kg', $IP => $CHIU_NUOC],
             'more' => $fr('2 m/s', '240 mm', '620 W', true, '< 70 dB')],
            ['name' => 'FAIRINO FR30', 'image' => 'fairino-fr30.webp', 'desc' => tr('Tải lớn nhất dòng FR, cho bốc xếp vật nặng.', 'Highest payload in the FR line, for heavy handling.'),
             'specs' => [$TAI => $toiDa('30 kg', '35 kg'), $TAM => '1403 mm', $LAP => '±0.1 mm', $NANG => '≈ 85 kg', $IP => $CHIU_NUOC],
             'more' => $fr('2 m/s', '240 mm', '600 W', true, '< 70 dB')],
        ],
    ],

    /* ======================= SMARTMORE ======================= */
    'smartmore-doc-ma' => [
        'group' => 'smartmore', 'type' => 'vision',
        'name'  => tr('Máy đọc mã thông minh', 'Smart Code Readers'),
        'icon'  => 'scanner',
        'intro' => tr('Máy đọc mã vạch, QR và mã khắc trên kim loại (DPM) dùng AI: loại gắn cố định, cầm tay và mô-đun.',
                      'AI readers for barcodes, QR and direct part marks (DPM): fixed-mount, handheld and module versions.'),
        'products' => [
            ['name' => 'SmartMore VS500MAX', 'image' => 'smartmore-vs500max.webp', 'desc' => tr('Siêu nhỏ gọn cho máy có không gian hẹp, đọc được nhiều mã một lần.', 'Ultra-compact reader for tight machines, reads many codes at once.'),
             'specs' => [$CB => '1.4 MP', tr('Số mã mỗi ảnh', 'Codes per image') => tr('tới 30', 'up to 30'), $GIAOTIEP => 'USB, RS-232']],
            ['name' => 'SmartMore VS600P', 'image' => 'smartmore-vs600p.webp', 'desc' => tr('Đọc mã khi hàng đang chạy trên băng tải, cài đặt bằng một nút bấm.', 'Reads codes on moving conveyors with one-button tuning.'),
             'specs' => [$CB => '1288 × 1088', tr('Tốc độ vật', 'Object speed') => tr('tới 2 m/s', 'up to 2 m/s'), $GIAOTIEP => 'RS-232, Ethernet, USB']],
            ['name' => 'SmartMore VS800P', 'image' => 'smartmore-vs800p.webp', 'desc' => tr('Ống kính lỏng lấy nét tự động tính bằng mili giây, thân rất nhỏ.', 'Liquid lens autofocus in milliseconds in a very small housing.'),
             'specs' => [$KC => '30 – 300 mm', tr('Kích thước', 'Size') => '47 × 25 × 43 mm', tr('Ống kính', 'Lens') => tr('Lỏng, 6 mm', 'Liquid, 6 mm')]],
            ['name' => 'SmartMore VS1000P', 'image' => 'smartmore-vs1000p.webp', 'desc' => tr('Tự lấy nét khoảng rộng, 4 vùng sáng độc lập cho bề mặt khó đọc.', 'Wide-range autofocus and 4 independent light zones for difficult surfaces.'),
             'specs' => [$KC => '100 – 1000 mm', tr('Tốc độ chụp', 'Frame rate') => tr('tới 60 fps', 'up to 60 fps'), $CS => tr('Đỏ / trắng, 24 mức', 'Red / white, 24 levels')]],
            ['name' => 'SmartMore VS2000', 'image' => 'smartmore-vs2000.webp', 'desc' => tr('Vùng nhìn rộng, độ phân giải cao, đọc nhiều mã cùng lúc cho kho và logistics.', 'Wide field of view and high resolution to read many codes at once, e.g. in logistics.'),
             'specs' => [$CB => '5 / 8 / 20 MP', $KC => '100 – 2000 mm', tr('Ống kính', 'Lens') => tr('Ngàm M / C, 8 – 25 mm', 'M / C mount, 8 – 25 mm'), $CS => '16 / 34 LED']],
            ['name' => 'SmartMore VHS8000', 'image' => 'smartmore-vhs8000.webp', 'desc' => tr('Máy đọc mã cầm tay công nghiệp, chịu rơi, đọc tốt mã khắc trên kim loại.', 'Rugged industrial handheld reader with strong DPM reading.'),
             'specs' => [$IP => 'IP67', tr('Chịu rơi', 'Drop resistance') => '2.5 m', $CS => tr('Đỏ / trắng / xanh', 'Red / white / blue')]],
            ['name' => 'SmartMore VSE Series', 'image' => 'smartmore-vse.webp', 'desc' => tr('Mô-đun đọc mã để tích hợp vào PDA, máy tính bảng, máy quét cầm tay.', 'Code reading module to build into PDAs, tablets and handheld scanners.'),
             'specs' => [$CB => '1.4 MP', tr('Số mã mỗi ảnh', 'Codes per image') => tr('tới 30', 'up to 30'), $GIAOTIEP => 'Modbus, PROFINET, EtherNet/IP, MC, FINS']],
        ],
    ],
    'smartmore-thi-giac' => [
        'group' => 'smartmore', 'type' => 'vision',
        'name'  => tr('Camera thông minh & phần mềm thị giác', 'Smart Cameras & Vision Software'),
        'icon'  => 'camera',
        'intro' => tr('Cảm biến thị giác tích hợp camera, đèn và AI để kiểm tra có/không, đếm, phân loại, đọc ký tự.',
                      'Vision sensors with camera, lighting and AI in one unit for presence checks, counting, sorting and OCR.'),
        'products' => [
            ['name' => 'SmartMore VN2000', 'image' => 'smartmore-vn2000.webp', 'desc' => tr('Camera thông minh nhỏ gọn, kiểm tra có/không và đếm trên chuyền tốc độ cao.', 'Compact smart camera for presence checks and counting on fast lines.'),
             'specs' => [tr('Lấy nét', 'Focus') => tr('Ống kính lỏng, tự động', 'Liquid lens, automatic'), $IP => 'IP67', tr('Lập trình', 'Programming') => tr('Không cần, 4 bước', 'None, 4 steps')]],
            ['name' => 'SmartMore VN4000', 'image' => 'smartmore-vn4000.webp', 'desc' => tr('Camera AI học từ ít ảnh mẫu: có/không, đếm, phân loại, đọc ký tự.', 'AI camera trained from a few samples: presence, counting, classification, OCR.'),
             'specs' => [tr('Khoảng cách làm việc', 'Working distance') => '100 – 1000 mm', tr('Tốc độ chụp', 'Frame rate') => tr('tới 60 fps', 'up to 60 fps'), $IP => 'IP67', 'Camera' => tr('Màu / đen trắng', 'Color / mono')]],
            ['name' => 'SmartMore ViMo', 'slug' => 'smartmore-vimo', 'desc' => tr('Nền tảng phần mềm AI kiểm tra ngoại quan: quản lý ảnh, huấn luyện mô hình và chạy trên chuyền.', 'AI visual inspection software: image management, model training and in-line running.'),
             'specs' => [tr('Gồm', 'Includes') => 'ViMo Cloud, Deeplearning, Studio', tr('Lập trình', 'Programming') => tr('Kéo thả, ít hoặc không cần code', 'Drag and drop, low / no code')]],
        ],
    ],
];
