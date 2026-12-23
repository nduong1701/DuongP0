<?php
/**
 * DANH MỤC SẢN PHẨM & DỊCH VỤ
 * --------------------------------------------------------------
 * Robot Dobot, FAIRINO và thiết bị thị giác SmartMore: xem data/hang-chinh.php.
 * File này chứa nhóm hãng ('groups'), dụng cụ gia công, dịch vụ và ngành phục vụ.
 *
 * Dữ liệu khai báo đã biết: công ty có nhập khẩu dụng cụ cắt gọt kim loại
 * (theo dữ liệu hải quan công khai). Các nhóm hàng dưới đây là danh mục
 * điển hình của nhà phân phối dụng cụ cắt gọt – hãy sửa / thêm / xoá cho
 * đúng mặt hàng, hãng và thông số công ty thực sự kinh doanh.
 *
 * 'icon' là tên biểu tượng trong includes/icons.php
 */

return [
    // Các nhóm lớn trên website, hiển thị theo đúng thứ tự này. 'brand' => true: hãng chủ lực.
    'groups' => [
        'dobot'     => ['name' => 'Dobot', 'title' => 'Robot Dobot', 'brand' => true, 'image' => 'dobot-cr10a.webp',
                        'intro' => 'Cobot công nghiệp 3 – 30 kg, robot để bàn, robot giáo dục và robot AI.'],
        'fairino'   => ['name' => 'FAIRINO', 'title' => 'Robot FAIRINO', 'brand' => true, 'image' => 'fairino-fr5.webp',
                        'intro' => 'Cobot 6 trục dòng FR, tải trọng 3 – 30 kg, tầm với tới 1.900 mm.'],
        'smartmore' => ['name' => 'SmartMore', 'title' => 'Thị giác máy SmartMore', 'brand' => true, 'image' => 'smartmore-vn4000.webp',
                        'intro' => 'Camera thông minh, máy đọc mã vạch / QR và phần mềm kiểm tra bằng AI.'],
        'dung-cu'   => ['name' => 'Dụng cụ gia công', 'title' => 'Dụng cụ gia công', 'brand' => false,
                        'intro' => 'Dao phay, mũi khoan, taro, dao tiện, đầu kẹp và dụng cụ đo.'],
    ],

    // Danh mục không khai báo 'group' thì thuộc nhóm 'dung-cu'
    'categories' => (require __DIR__ . '/hang-chinh.php') + [
        'dao-phay' => [
            'name'  => 'Dao phay',
            'icon'  => 'endmill',
            'intro' => 'Dao phay ngón, dao phay cầu, dao phay mặt và dao phay định hình cho trung tâm gia công CNC.',
            'products' => [
                ['name' => 'Dao phay ngón carbide 4 me', 'desc' => 'Phay vai, phay rãnh thép carbon, thép hợp kim. Lớp phủ chịu nhiệt.',
                 'specs' => ['Vật liệu' => 'Carbide nguyên khối', 'Đường kính' => 'Ø1 – Ø20 mm', 'Số me' => '4', 'Lớp phủ' => 'AlTiN / TiSiN']],
                ['name' => 'Dao phay cầu (ball nose)', 'desc' => 'Gia công bề mặt 3D, khuôn mẫu, hoàn thiện biên dạng cong.',
                 'specs' => ['Vật liệu' => 'Carbide', 'Bán kính' => 'R0.5 – R10 mm', 'Số me' => '2 / 4']],
                ['name' => 'Dao phay mặt gắn mảnh', 'desc' => 'Phay mặt phẳng năng suất cao, thay mảnh nhanh, tiết kiệm chi phí.',
                 'specs' => ['Đường kính' => 'Ø40 – Ø160 mm', 'Kiểu lắp' => 'Lỗ trục / chuôi trụ']],
            ],
        ],
        'mui-khoan' => [
            'name'  => 'Mũi khoan',
            'icon'  => 'drill',
            'intro' => 'Mũi khoan carbide, HSS, mũi khoan có lỗ tưới nguội và mũi khoan tâm cho mọi vật liệu.',
            'products' => [
                ['name' => 'Mũi khoan carbide lỗ tưới nguội', 'desc' => 'Khoan sâu, tốc độ cao trên máy CNC, thoát phoi tốt.',
                 'specs' => ['Đường kính' => 'Ø3 – Ø20 mm', 'Chiều sâu' => '3xD / 5xD / 8xD', 'Góc mũi' => '140°']],
                ['name' => 'Mũi khoan HSS-Co', 'desc' => 'Khoan thép không gỉ, thép hợp kim trên máy khoan và máy phay.',
                 'specs' => ['Vật liệu' => 'HSS-Co 5% / 8%', 'Đường kính' => 'Ø1 – Ø13 mm']],
                ['name' => 'Mũi khoan tâm (center drill)', 'desc' => 'Định tâm trước khi khoan, chống lệch tâm lỗ.',
                 'specs' => ['Góc' => '60° / 90°', 'Vật liệu' => 'HSS / Carbide']],
            ],
        ],
        'mui-taro' => [
            'name'  => 'Mũi taro & ren',
            'icon'  => 'tap',
            'intro' => 'Taro máy xoắn, taro thẳng, taro nén và dao phay ren cho hệ ren hệ mét, UNC, UNF, ống.',
            'products' => [
                ['name' => 'Taro xoắn cho lỗ tịt', 'desc' => 'Đẩy phoi ngược lên, phù hợp lỗ không thông.',
                 'specs' => ['Hệ ren' => 'M2 – M24', 'Vật liệu' => 'HSS-E / HSS-PM']],
                ['name' => 'Taro mũi nhọn cho lỗ thông', 'desc' => 'Đẩy phoi về phía trước, tốc độ cắt cao.',
                 'specs' => ['Hệ ren' => 'M2 – M24', 'Lớp phủ' => 'TiN / TiCN']],
                ['name' => 'Dao phay ren carbide', 'desc' => 'Gia công ren trên CNC, một dao nhiều đường kính.',
                 'specs' => ['Bước ren' => '0.5 – 3.0 mm', 'Vật liệu' => 'Carbide']],
            ],
        ],
        'dao-tien' => [
            'name'  => 'Dao tiện & mảnh chíp',
            'icon'  => 'insert',
            'intro' => 'Cán dao tiện ngoài, tiện trong, dao cắt đứt và mảnh chíp (insert) tiêu chuẩn ISO.',
            'products' => [
                ['name' => 'Mảnh chíp tiện CNMG / WNMG / DNMG', 'desc' => 'Tiện thô và bán tinh thép, inox, gang.',
                 'specs' => ['Tiêu chuẩn' => 'ISO', 'Vật liệu gia công' => 'P / M / K']],
                ['name' => 'Cán dao tiện ngoài', 'desc' => 'Kẹp mảnh chắc chắn, tương thích mảnh tiêu chuẩn.',
                 'specs' => ['Kích thước cán' => '16×16 – 32×32 mm']],
                ['name' => 'Dao cắt đứt – tiện rãnh', 'desc' => 'Cắt đứt phôi, tiện rãnh trong và ngoài.',
                 'specs' => ['Chiều rộng' => '2 – 6 mm']],
            ],
        ],
        'dau-kep' => [
            'name'  => 'Đầu kẹp & đồ gá',
            'icon'  => 'holder',
            'intro' => 'Bầu kẹp dao BT/HSK, collet ER, đầu kẹp thủy lực, ê tô và phụ kiện gá đặt.',
            'products' => [
                ['name' => 'Bầu kẹp dao BT30 / BT40 / BT50', 'desc' => 'Độ đảo thấp, cân bằng động cho tốc độ cao.',
                 'specs' => ['Chuẩn côn' => 'BT / HSK / CAT', 'Độ đảo' => '≤ 3 µm']],
                ['name' => 'Collet ER', 'desc' => 'Kẹp dao chuôi trụ, nhiều cỡ.',
                 'specs' => ['Dòng' => 'ER11 – ER40']],
                ['name' => 'Ê tô máy CNC', 'desc' => 'Kẹp phôi chính xác, độ cứng vững cao.',
                 'specs' => ['Độ mở' => '100 – 200 mm']],
            ],
        ],
        'dung-cu-do' => [
            'name'  => 'Dụng cụ đo',
            'icon'  => 'caliper',
            'intro' => 'Thước cặp, panme, đồng hồ so, dưỡng kiểm ren phục vụ kiểm tra chất lượng.',
            'products' => [
                ['name' => 'Thước cặp điện tử', 'desc' => 'Đo nhanh, độ phân giải 0.01 mm.',
                 'specs' => ['Phạm vi' => '0 – 150 / 200 / 300 mm']],
                ['name' => 'Panme đo ngoài', 'desc' => 'Đo chính xác đường kính ngoài.',
                 'specs' => ['Độ chính xác' => '0.001 mm']],
                ['name' => 'Dưỡng kiểm ren (Go / No-Go)', 'desc' => 'Kiểm tra ren trong và ngoài theo tiêu chuẩn.',
                 'specs' => ['Cấp chính xác' => '6H / 6g']],
            ],
        ],
    ],

    'services' => [
        ['icon' => 'globe',   'title' => 'Nhập khẩu & phân phối', 'text' => 'Nhập khẩu và phân phối robot, thiết bị thị giác máy, dụng cụ cắt gọt và đồ gá; cung ứng ổn định cho nhà máy.'],
        ['icon' => 'gear',    'title' => 'Tư vấn giải pháp', 'text' => 'Chọn robot theo tải trọng và tầm với, chọn camera / máy đọc mã theo ứng dụng, chọn dao và chế độ cắt theo vật liệu.'],
        ['icon' => 'truck',   'title' => 'Giao hàng nhanh', 'text' => 'Giao hàng tận nhà máy tại Hà Nội và các khu công nghiệp miền Bắc.'],
        ['icon' => 'shield',  'title' => 'Hàng chính hãng', 'text' => 'Hàng hoá có nguồn gốc rõ ràng, đầy đủ chứng từ nhập khẩu và hoá đơn VAT.'],
    ],

    'industries' => [
        'Gia công cơ khí chính xác', 'Linh kiện điện tử', 'Ô tô – xe máy', 'Khuôn mẫu', 'Chế tạo máy', 'Thiết bị công nghiệp', 'Đóng gói – kho vận', 'Giáo dục – đào tạo nghề',
    ],
];
