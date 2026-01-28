<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #8B0000 0%, #DC143C 50%, #FFD700 100%);
            min-height: 100vh;
            padding: 0;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Tết Decorations */
        body::before, body::after {
            content: "🧧";
            position: fixed;
            font-size: 40px;
            opacity: 0.8;
            pointer-events: none;
            z-index: 0;
        }
        
        body::before {
            bottom: 20px;
            left: 20px;
            animation: bounce 2s ease-in-out infinite;
        }
        
        body::after {
            bottom: 20px;
            right: 20px;
            animation: bounce 2s ease-in-out 0.5s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        /* Top Navigation Bar */
        .navbar {
            background: linear-gradient(90deg, #8B0000 0%, #DC143C 100%);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            box-shadow: 0 10px 40px rgba(220, 20, 60, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 4px solid #FFD700;
        }
        
        .navbar-brand {
            color: white;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        
        .navbar-brand i {
            color: #FFD700;
            margin-right: 10px;
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        }
        
        /* Main Container */
        .main-container {
            display: flex;
            flex: 1;
        }
        
        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #8B0000 0%, #DC143C 100%);
            backdrop-filter: blur(10px);
            padding: 30px 0;
            box-shadow: 2px 0 20px rgba(220, 20, 60, 0.3);
            position: fixed;
            height: calc(100vh - 70px);
            overflow-y: auto;
            z-index: 100;
        }
        
        .sidebar-item {
            padding: 15px 25px;
            color: #FFE5B4;
            cursor: pointer;
            transition: all 0.3s;
            border-left: 4px solid transparent;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .sidebar-item:hover, .sidebar-item.active {
            color: #FFD700;
            background: rgba(255, 215, 0, 0.15);
            border-left-color: #FFD700;
        }
        
        .sidebar-item i {
            width: 20px;
        }
        
        /* Content Area */
        .content {
            margin-left: 280px;
            flex: 1;
            padding: 40px;
            overflow-y: auto;
            position: relative;
            z-index: 10;
        }
        
        /* Page Header */
        .page-header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            margin-bottom: 30px;
            border-top: 5px solid #FFD700;
            border-left: 5px solid #DC143C;
        }
        
        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: #8B0000;
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }
        
        .page-title i {
            color: #DC143C;
            text-shadow: 0 0 10px rgba(220, 20, 60, 0.3);
        }
        
        .page-subtitle {
            color: #999;
            font-size: 14px;
            margin-top: 5px;
        }
        
        /* Form Container */
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            border-top: 5px solid #DC143C;
            border-left: 5px solid #FFD700;
        }
        
        .form-header {
            background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%);
            padding: 25px 30px;
            color: white;
        }
        
        .form-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }
        
        .form-body {
            padding: 40px;
        }
        
        /* Form Groups */
        .form-group {
            margin-bottom: 30px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #8B0000;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="file"] {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s;
        }
        
        .form-group input[type="text"]:focus,
        .form-group input[type="number"]:focus,
        .form-group input[type="file"]:focus {
            outline: none;
            border-color: #DC143C;
            box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.1);
            background: rgba(220, 20, 60, 0.02);
        }
        
        .form-group input::placeholder {
            color: #ccc;
        }
        
        /* Image Preview Section */
        .image-section {
            margin-bottom: 40px;
            padding-bottom: 40px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .image-section label {
            display: block;
            margin-bottom: 15px;
            color: #8B0000;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .current-image {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            border: 2px dashed #DC143C;
        }
        
        .current-image img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            border: 3px solid #FFD700;
        }
        
        .current-image img:hover {
            transform: scale(1.05);
        }
        
        .image-label {
            color: #999;
            font-size: 12px;
            margin-top: 10px;
            font-weight: 500;
        }
        
        .file-upload-wrapper input[type="file"] {
            padding: 15px;
            background: white;
            border: 2px dashed #DC143C;
            cursor: pointer;
        }
        
        .file-upload-wrapper input[type="file"]:hover {
            background: rgba(220, 20, 60, 0.02);
        }
        
        .file-help {
            font-size: 12px;
            color: #999;
            margin-top: 8px;
            margin-left: 5px;
        }
        
        /* Form Actions */
        .form-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #f0f0f0;
        }
        
        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #DC143C 0%, #8B0000 100%);
            color: white;
            box-shadow: 0 5px 20px rgba(220, 20, 60, 0.3);
            border: 2px solid #FFD700;
        }
        
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(220, 20, 60, 0.5);
            background: linear-gradient(135deg, #8B0000 0%, #DC143C 100%);
        }
        
        .btn-cancel {
            background: #f0f0f0;
            color: #666;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-cancel:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
        }
        
        /* Flash Alerts */
        .alert-container {
            position: fixed;
            top: 90px;
            right: 20px;
            max-width: 400px;
            z-index: 9999;
        }
        
        .alert {
            padding: 16px 24px;
            border-radius: 10px;
            margin-bottom: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            animation: slideIn 0.3s ease-out, slideOut 0.3s ease-out 4.7s;
            position: relative;
            overflow: hidden;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(450px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(450px);
                opacity: 0;
            }
        }
        
        .alert::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 100%;
            animation: shrink 5s linear;
        }
        
        @keyframes shrink {
            from {
                width: 100%;
            }
            to {
                width: 0;
            }
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 5px solid #28a745;
        }
        
        .alert-success::after {
            background: #28a745;
        }
        
        .alert-error {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 5px solid #dc3545;
        }
        
        .alert-error::after {
            background: #dc3545;
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            color: #856404;
            border-left: 5px solid #ffc107;
        }
        
        .alert-warning::after {
            background: #ffc107;
        }
        
        .alert-info {
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
            color: #0c5460;
            border-left: 5px solid #17a2b8;
        }
        
        .alert-info::after {
            background: #17a2b8;
        }
        
        .alert i {
            font-size: 18px;
            flex-shrink: 0;
        }
        
        .alert-close {
            margin-left: auto;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 20px;
            opacity: 0.7;
            transition: opacity 0.2s;
        }
        
        .alert-close:hover {
            opacity: 1;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Flash Messages Container -->
    <div class="alert-container" id="alertContainer"></div>
    
    <!-- Top Navigation -->
    <div class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-cubes"></i> 🎉 Quản lý Kho Sản phẩm Tết 🎉
        </div>
    </div>
    
    <!-- Main Container -->
    <div class="main-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <a href="index.php" class="sidebar-item">
                <i class="fas fa-box"></i> Sản phẩm
            </a>
            <div class="sidebar-item">
                <i class="fas fa-list"></i> Danh mục
            </div>
            <div class="sidebar-item">
                <i class="fas fa-shopping-cart"></i> Đơn hàng
            </div>
            <div class="sidebar-item">
                <i class="fas fa-chart-bar"></i> Báo cáo
            </div>
            <div class="sidebar-item">
                <i class="fas fa-cog"></i> Cài đặt
            </div>
        </div>
        
        <!-- Content Area -->
        <div class="content">
            <!-- Flash Messages Display -->
            <?php
            require_once 'helpers/flash.php';
            
            $flashes = get_all_flash();
            foreach ($flashes as $type => $message):
                $icons = [
                    'success' => 'fas fa-check-circle',
                    'error' => 'fas fa-exclamation-circle',
                    'warning' => 'fas fa-exclamation-triangle',
                    'info' => 'fas fa-info-circle'
                ];
                $icon = $icons[$type] ?? 'fas fa-info-circle';
            ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const alertContainer = document.getElementById('alertContainer');
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-<?= $type ?>';
                    alertDiv.innerHTML = `
                        <i class="<?= $icon ?>"></i>
                        <span><?= htmlspecialchars($message) ?></span>
                        <button class="alert-close" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    alertContainer.appendChild(alertDiv);
                    
                    // Auto remove after 5 seconds
                    setTimeout(function() {
                        if (alertDiv.parentElement) {
                            alertDiv.remove();
                        }
                    }, 5000);
                });
            </script>
            <?php endforeach; ?>
            
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-title">
                    <i class="fas fa-edit"></i>
                    Sửa sản phẩm
                </div>
                <div class="page-subtitle">Cập nhật thông tin sản phẩm #<?= str_pad($product['id'], 5, '0', STR_PAD_LEFT) ?></div>
            </div>
            
            <!-- Form -->
            <form method="post" enctype="multipart/form-data" class="form-container">
                <div class="form-header">
                    <h3><i class="fas fa-pen-to-square"></i> Biểu mẫu chỉnh sửa</h3>
                </div>
                
                <div class="form-body">
                    <input type="hidden" name="old_image" value="<?= htmlspecialchars($product['image']) ?>">
                    
                    <!-- Image Section -->
                    <div class="image-section">
                        <label><i class="fas fa-image"></i> Ảnh sản phẩm hiện tại</label>
                        <div class="current-image">
                            <?php if ($product['image']): ?>
                                <img src="public/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                <div class="image-label">📸 <?= htmlspecialchars($product['image']) ?></div>
                            <?php else: ?>
                                <div style="color: #ccc; padding: 40px; font-size: 14px;">
                                    <i class="fas fa-image" style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                                    Không có ảnh
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <label style="margin-top: 20px;"><i class="fas fa-cloud-upload-alt"></i> Thay đổi ảnh</label>
                        <div class="file-upload-wrapper">
                            <input type="file" name="image" accept="image/*">
                        </div>
                        <div class="file-help"><i class="fas fa-info-circle"></i> Chọn tệp ảnh để thay đổi (JPG, PNG, GIF)</div>
                    </div>
                    
                    <!-- Tên sản phẩm -->
                    <div class="form-group">
                        <label for="name"><i class="fas fa-box"></i> Tên sản phẩm</label>
                        <input 
                            type="text" 
                            id="name"
                            name="name" 
                            value="<?= htmlspecialchars($product['name']) ?>"
                            placeholder="Nhập tên sản phẩm..."
                            required
                        >
                    </div>
                    
                    <!-- Giá -->
                    <div class="form-group">
                        <label for="price"><i class="fas fa-dollar-sign"></i> Giá (VND)</label>
                        <input 
                            type="number" 
                            id="price"
                            name="price" 
                            value="<?= htmlspecialchars($product['price']) ?>"
                            placeholder="Nhập giá sản phẩm..."
                            min="0"
                            step="1000"
                            required
                        >
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-check-circle"></i> Cập nhật sản phẩm
                        </button>
                        <a href="index.php" class="btn btn-cancel">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
