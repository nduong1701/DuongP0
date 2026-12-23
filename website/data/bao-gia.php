<?php
/**
 * Danh sách chọn và nội dung mặc định của báo giá.
 * Thông tin in trên báo giá (tài khoản ngân hàng, điều khoản…) sửa trong trang quản trị, mục "Mẫu báo giá".
 */
return [
    // Loại tiền: mã => [tên, số chữ số lẻ]. Thêm loại tiền mới thì thêm một dòng ở đây.
    'currencies' => [
        'VND' => ['Việt Nam đồng', 0],
        'USD' => ['Đô la Mỹ', 2],
        'CNY' => ['Nhân dân tệ', 2],
        'KRW' => ['Won Hàn Quốc', 0],
        'JPY' => ['Yên Nhật', 0],
        'EUR' => ['Euro', 2],
        'SGD' => ['Đô la Singapore', 2],
        'TWD' => ['Đô la Đài Loan', 2],
        'HKD' => ['Đô la Hồng Kông', 2],
        'THB' => ['Baht Thái', 2],
        'GBP' => ['Bảng Anh', 2],
    ],
    // Thuế GTGT (%); 'x' là hàng không chịu thuế
    'vat' => ['0' => '0%', '5' => '5%', '8' => '8%', '10' => '10%', 'x' => 'Không chịu thuế'],
    'units' => ['Cái', 'Bộ', 'Chiếc', 'Hộp', 'Mét', 'Gói', 'Lần', 'pcs', 'set', 'box', 'm'],

    // Giá trị ban đầu của "Mẫu báo giá", dùng cho tới khi quản trị chính lưu nội dung riêng
    'defaults' => [
        'phone' => '',
        'email' => '',
        'bank_vnd' => '',
        'bank_fx' => '',
        'valid_days' => '7',
        'vat' => '8',
        'place_vi' => 'Hà Nội',
        'place_en' => 'Hanoi',
        'department_vi' => 'Phòng Kinh Doanh',
        'department_en' => 'Sales Department',
        'terms_vi' => "Hàng có sẵn: Thanh toán 100% giá trị đơn hàng trước khi xuất kho.\nHàng đặt: Đặt cọc 50% khi xác nhận đặt hàng; thanh toán 50% còn lại trong vòng 05 ngày kể từ khi được thông báo hàng về.",
        'terms_en' => "In-stock items: 100% payment before dispatch.\nItems to order: 50% deposit on order confirmation; the remaining 50% within 5 days of notice that the goods have arrived.",
        'warranty_vi' => 'Thời gian bảo hành: 12 tháng kể từ ngày giao hàng.',
        'warranty_en' => 'Warranty period: 12 months from the delivery date.',
    ],
];
