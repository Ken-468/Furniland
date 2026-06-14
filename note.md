# MVC
- Model: thao tác với CSDL nhận yêu cầu từ controller
- View: hiển thị giao diện
- Controller: nhận yêu cầu từ router - thao tác với model - trả kết quả về view

- Router (điều hướng - index.php): nhận giá trị từ url từ biến act nếu như nó trả về 1 giá trị thì gọi đến controller tương ứng để xử lí



# Chức năng

# Yến
- Đăng ký đăng nhập, quên pass 
+ views/authentication/ all ------- authenticationController.php
- Bình luận + Quản lý bình luận 
+ views/product/detail.php ------ admin/view/review ------- reviewController.php

# Hoài Ngọc
- Giỏ hàng, thanh toán 
+ views/order + cart ---- order + cart .controller

# Bảo Ngọc
- Hiển thị danh mục + sản phẩm + chi tiết sản phẩm
+ views/category + product  ------ cate + pro . controller
- Tìm kiếm
+ views/product/search ---- productController
- Thông tin cá nhân + lịch sử đặt hàng
+ views/account/all ---- accountController.php

# Văn

- Quản lý người dùng
+ admin/views/account/all + accountController.php
- Quản lý đơn hàng
+ admin/order/all + orderController.php
- Thống kê 
+ admin/view/dashboard.php --- dashboardController.php


# Khánh Linh
- Quản lý sản phẩm
+ admin/product/all + productController.php
- Quản lý danh mục
+ admin/category/all + categoryController.php

# models/model.php + commons/model.php -- all đều học
# index.php
