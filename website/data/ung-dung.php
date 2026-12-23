<?php
/**
 * ỨNG DỤNG – hiện ở trang ung-dung.php và lưới biểu tượng trên trang chủ
 * --------------------------------------------------------------
 * Dùng chung cho cả hai ngôn ngữ: tr('Tiếng Việt', 'English').
 *   'icon'     = tên biểu tượng trong includes/icons.php
 *   'image'    = tên file trong assets/img/ung-dung/ (nên 720x450). Bỏ trống thì hiện biểu tượng.
 *   'info'     = thông tin khách nên gửi để được tư vấn đúng
 *   'products' = mã sản phẩm gợi ý (phần sau ?sp= trên địa chỉ trang chi tiết)
 *   'cats'     = mã danh mục gợi ý (như 'dao-phay'), hiện sau các sản phẩm
 */

return [
    'cap-phoi-cnc' => [
        'name' => tr('Cấp phôi máy CNC', 'CNC machine tending'), 'icon' => 'cnc', 'image' => 'cap-phoi-cnc.webp',
        'text' => tr('Robot lấy phôi từ khay, đặt vào mâm cặp hoặc ê tô, rồi lấy chi tiết đã gia công ra.', 'The robot takes blanks from a tray, loads the chuck or vise and removes finished parts.'),
        'info' => tr('trọng lượng phôi, kiểu kẹp, khoảng mở cửa máy', 'blank weight, clamping type, machine door opening'),
        'products' => ['dobot-cr10a', 'dobot-cr16a', 'fairino-fr10', 'fairino-fr16'],
    ],
    'xep-pallet' => [
        'name' => tr('Xếp pallet & bốc xếp', 'Palletizing & handling'), 'icon' => 'pallet', 'image' => 'xep-pallet.webp',
        'text' => tr('Nhấc thùng, bao từ băng tải và xếp lên pallet theo kiểu xếp đã cài sẵn.', 'Lifts cartons and bags off the conveyor and stacks them on pallets in a set pattern.'),
        'info' => tr('trọng lượng thùng, chiều cao xếp, số thùng mỗi phút', 'carton weight, stack height, cartons per minute'),
        'products' => ['dobot-cr20a', 'dobot-cr30h', 'fairino-fr20', 'fairino-fr30'],
    ],
    'han' => [
        'name' => tr('Hàn', 'Welding'), 'icon' => 'weld', 'image' => 'han.webp',
        'text' => tr('Đưa mỏ hàn chạy đều theo đường đã dạy, mối hàn giống nhau trên cả loạt chi tiết.', 'Moves the torch steadily along a taught path for consistent welds across a batch.'),
        'info' => tr('vật liệu, chiều dày, hãng máy hàn đang dùng', 'material, thickness, your welding machine brand'),
        'products' => ['dobot-cr6al', 'fairino-fr5', 'fairino-fr5-wml', 'fairino-fr10'],
    ],
    'lap-rap' => [
        'name' => tr('Lắp ráp & siết vít', 'Assembly & screwdriving'), 'icon' => 'nut', 'image' => 'lap-rap.webp',
        'text' => tr('Gắn linh kiện, siết vít, ép chốt lặp lại chính xác trên bàn thao tác hoặc chuyền nhỏ.', 'Fits components, drives screws and presses pins repeatably at a bench or on a small line.'),
        'info' => tr('kích thước chi tiết, lực siết, dung sai lắp', 'part size, tightening torque, fit tolerance'),
        'products' => ['dobot-cr3a', 'dobot-cr5a', 'dobot-m1-pro', 'fairino-fr3'],
    ],
    'mai-danh-bong' => [
        'name' => tr('Mài & đánh bóng', 'Grinding & polishing'), 'icon' => 'polish', 'image' => 'mai-danh-bong.webp',
        'text' => tr('Cảm biến lực giữ đầu mài áp đều lên bề mặt, công nhân không phải đứng trong bụi và tiếng ồn.', 'Force sensing keeps even pressure on the surface, so operators stay away from dust and noise.'),
        'info' => tr('vật liệu, hình dạng bề mặt, độ bóng cần đạt', 'material, surface shape, finish required'),
        'products' => ['dobot-craf', 'dobot-cra-ip68'],
    ],
    'gap-dat' => [
        'name' => tr('Gắp đặt & đóng gói', 'Pick, place & pack'), 'icon' => 'pick', 'image' => 'gap-dat.webp',
        'text' => tr('Gắp sản phẩm từ băng tải, khay hoặc máy rồi đặt vào hộp, khay thành phẩm.', 'Picks products from conveyors, trays or machines and places them into boxes or trays.'),
        'info' => tr('trọng lượng, nhịp máy, cách gắp (kẹp hay hút)', 'weight, cycle time, gripping method (fingers or suction)'),
        'products' => ['dobot-cr5a', 'dobot-cr12a', 'dobot-mg400', 'fairino-fr5'],
    ],
    'phun-keo' => [
        'name' => tr('Phun keo & tra keo', 'Gluing & dispensing'), 'icon' => 'glue', 'image' => 'phun-keo.webp',
        'text' => tr('Đi đầu phun theo đường cong với tốc độ đều để đường keo liền và đều bề dày.', 'Follows curves at constant speed for a continuous, even bead.'),
        'info' => tr('loại keo, chiều dài đường keo, kích thước chi tiết', 'adhesive type, bead length, part size'),
        'products' => ['dobot-mg400', 'dobot-cr5a', 'dobot-cr6al'],
    ],
    'kiem-tra' => [
        'name' => tr('Kiểm tra ngoại quan', 'Visual inspection'), 'icon' => 'inspect', 'image' => 'kiem-tra.webp',
        'text' => tr('Camera AI kiểm tra có / không, đếm, phân loại và đọc ký tự ngay trên chuyền.', 'AI cameras check presence, count, sort and read characters on the line.'),
        'info' => tr('ảnh lỗi mẫu, vùng cần kiểm, tốc độ chuyền', 'sample defect images, inspection area, line speed'),
        'products' => ['smartmore-vn2000', 'smartmore-vn4000', 'smartmore-vimo', 'dobot-vx500'],
    ],
    'doc-ma' => [
        'name' => tr('Đọc mã & truy vết', 'Code reading & traceability'), 'icon' => 'qr', 'image' => 'doc-ma.webp',
        'text' => tr('Đọc mã vạch, QR và mã khắc trên kim loại để theo dõi từng sản phẩm qua các công đoạn.', 'Reads barcodes, QR and direct part marks to track every item through production.'),
        'info' => tr('loại mã, khoảng cách đọc, tốc độ băng tải', 'code type, reading distance, conveyor speed'),
        'products' => ['smartmore-vs800p', 'smartmore-vs1000p', 'smartmore-vs2000', 'smartmore-vhs8000'], 'cats' => ['smartmore-doc-ma'],
    ],
    'dao-tao' => [
        'name' => tr('Đào tạo & nghiên cứu', 'Education & research'), 'icon' => 'edu', 'image' => 'dao-tao.webp',
        'text' => tr('Robot để bàn và hệ hai tay cho phòng thực hành, trường nghề và nhóm nghiên cứu AI.', 'Desktop robots and dual-arm systems for labs, vocational schools and AI research teams.'),
        'info' => tr('số bộ thiết bị, cấp học, nội dung thực hành', 'number of sets, education level, lab topics'),
        'products' => ['dobot-magician-e6', 'dobot-magician', 'dobot-magician-lite', 'dobot-x-trainer'], 'cats' => ['dobot-giao-duc'],
    ],
    'cat-got' => [
        'name' => tr('Cắt gọt kim loại', 'Metal cutting'), 'icon' => 'endmill',
        'text' => tr('Dao phay, mũi khoan, taro, dao tiện, đầu kẹp và dụng cụ đo cho máy CNC và máy vạn năng.', 'End mills, drills, taps, turning tools, holders and gauges for CNC and conventional machines.'),
        'info' => tr('vật liệu gia công, đường kính, loại máy', 'workpiece material, diameter, machine type'),
        'cats' => ['dao-phay', 'mui-khoan', 'mui-taro', 'dao-tien', 'dau-kep', 'dung-cu-do'],
    ],
];
