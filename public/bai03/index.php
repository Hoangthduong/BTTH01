<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hiển thị Dữ liệu Sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <h1>Danh Sách Sinh Viên</h1>

    <?php
    // --- Cấu hình ---
    $file = 'data.csv'; // Đổi tên file nếu cần
    $delimiter = ','; // Dấu phân cách cột (thường là ',' hoặc ';')
    // -----------------

    // Kiểm tra xem file có tồn tại không
    if (!file_exists($file)) {
        echo '<p class="error">Lỗi: Không tìm thấy file dữ liệu **' . $file . '**.</p>';
    } else {
        // Mở file để đọc
        if (($handle = fopen($file, 'r')) !== FALSE) {
            echo '<table>';

            // Đọc dòng đầu tiên để lấy tiêu đề (header)
            $header = fgetcsv($handle, 1000, $delimiter);
            
            if ($header) {
                // Hiển thị tiêu đề bảng
                echo '<thead><tr>';
                foreach ($header as $col_name) {
                    echo '<th>' . htmlspecialchars($col_name) . '</th>';
                }
                echo '</tr></thead>';

                // Bắt đầu phần thân bảng
                echo '<tbody>';

                // Lặp qua từng dòng dữ liệu còn lại
                while (($data = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
                    echo '<tr>';
                    // Hiển thị dữ liệu từng cột
                    foreach ($data as $cell_data) {
                        echo '<td>' . htmlspecialchars($cell_data) . '</td>';
                    }
                    echo '</tr>';
                }
                
                echo '</tbody>';
            } else {
                 echo '<p class="error">Lỗi: File **' . $file . '** không chứa dữ liệu hoặc không thể đọc được.</p>';
            }

            echo '</table>';
            
            // Đóng file
            fclose($handle);
        } else {
            echo '<p class="error">Lỗi: Không thể mở file **' . $file . '**.</p>';
        }
    }
    ?>

</body>
</html>