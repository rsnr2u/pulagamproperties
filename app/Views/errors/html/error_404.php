<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | Pulagam Properties</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --brand-primary: #153059;
            --brand-accent: #facc3d;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .error-container {
            max-width: 600px;
            width: 100%;
            text-align: center;
            background: #ffffff;
            padding: 60px 40px;
            border-radius: 32px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.03);
            position: relative;
            overflow: hidden;
        }

        .error-code {
            font-size: 120px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--brand-primary), #2a5298);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            opacity: 0.15;
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 0;
        }

        .error-content {
            position: relative;
            z-index: 1;
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
            background: rgba(21, 48, 89, 0.05);
            color: var(--brand-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 24px;
            margin: 0 auto 30px;
        }

        h1 {
            font-weight: 800;
            color: var(--brand-primary);
            margin-bottom: 16px;
            font-size: 2.5rem;
        }

        p {
            color: #64748b;
            font-size: 1.1rem;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .btn-home {
            background-color: var(--brand-primary);
            color: #ffffff;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 10px 20px rgba(21, 48, 89, 0.15);
        }

        .btn-home:hover {
            background-color: #0d2140;
            transform: translateY(-2px);
            color: #fff;
            box-shadow: 0 15px 30px rgba(21, 48, 89, 0.2);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #e2e8f0;
            color: #64748b;
            padding: 12px 32px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            margin-left: 10px;
        }

        .btn-outline:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: rgba(21, 48, 89, 0.02);
        }

        .decorative-circle {
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(21, 48, 89, 0.03) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 0;
        }

        .circle-1 { top: -150px; right: -150px; }
        .circle-2 { bottom: -150px; left: -150px; }
    </style>
</head>
<body>

    <div class="error-container">
        <div class="decorative-circle circle-1"></div>
        <div class="decorative-circle circle-2"></div>
        
        <div class="error-code">404</div>
        
        <div class="error-content">
            <div class="icon-wrapper">
                <i data-lucide="map-pinned" size="40"></i>
            </div>
            
            <h1>Lost in the Neighborhood?</h1>
            <p>
                We couldn't find the plot or page you were looking for. <br>
                It might have moved to a new prime location.
            </p>
            
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="/" class="btn-home">
                    <i data-lucide="home" size="20"></i> Back to Home
                </a>
                <a href="/projects" class="btn-outline">
                    <i data-lucide="search" size="20"></i> Browse Projects
                </a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
