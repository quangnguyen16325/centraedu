<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Không tìm thấy trang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <style>
        :root {
            --primary: #1E3A8A;
            --primary-dark: #172554;
            --primary-rgb: 30, 58, 138;
            --bg-dark: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.7);
            --text-main: #f8fafc;
            --text-sub: #94a3b8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            padding: 20px;
        }

        .glow-circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            z-index: 1;
            opacity: 0.4;
            pointer-events: none;
        }

        .glow-1 {
            width: 350px;
            height: 350px;
            background: linear-gradient(135deg, var(--primary) 0%, #3b82f6 100%);
            top: -100px;
            left: -50px;
            animation: floatGlow1 12s infinite alternate ease-in-out;
        }

        .glow-2 {
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, #10b981 0%, var(--primary) 100%);
            bottom: -150px;
            right: -50px;
            animation: floatGlow2 15s infinite alternate ease-in-out;
        }

        @keyframes floatGlow1 {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(50px, 30px) scale(1.1); }
        }

        @keyframes floatGlow2 {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-40px, -50px) scale(1.05); }
        }

        .error-container {
            position: relative;
            z-index: 10;
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 48px 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: cardEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .icon-wrap {
            margin-bottom: 24px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(var(--primary-rgb), 0.15);
            border: 1px solid rgba(var(--primary-rgb), 0.3);
            color: var(--primary);
            font-size: 42px;
            animation: floatIcon 4s infinite ease-in-out;
            box-shadow: 0 10px 25px -5px rgba(var(--primary-rgb), 0.3);
        }

        @keyframes floatIcon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .status-code {
            font-size: 110px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #ff7e7e 0%, var(--primary) 50%, #7e1010 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
            letter-spacing: -2px;
        }

        .title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 12px;
            color: var(--text-main);
        }

        .description {
            font-size: 15px;
            color: var(--text-sub);
            line-height: 1.6;
            margin-bottom: 32px;
            font-weight: 300;
        }

        .btn-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #fff;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px -5px rgba(var(--primary-rgb), 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(var(--primary-rgb), 0.6);
            background: linear-gradient(135deg, #992323 0%, var(--primary) 100%);
        }

        .btn-home:active {
            transform: translateY(0);
        }

        @media (max-width: 480px) {
            .error-container {
                padding: 36px 24px;
            }
            .status-code {
                font-size: 90px;
            }
            .title {
                font-size: 20px;
            }
            .description {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    <div class="glow-circle glow-1"></div>
    <div class="glow-circle glow-2"></div>

    <div class="error-container">
        <div class="icon-wrap">
            <i class="fa fa-exclamation-triangle"></i>
        </div>
        <h1 class="status-code">404</h1>
        <h2 class="title">Không tìm thấy trang</h2>
        <p class="description">
            Đường dẫn bạn đang truy cập không tồn tại, đã bị xóa hoặc đã chuyển sang địa chỉ khác. Vui lòng quay lại trang chủ.
        </p>
        <a href="/" class="btn-home">
            <i class="fa fa-home"></i> Quay về trang chủ
        </a>
    </div>

</body>
</html>