<?php

use Server\App\Http\Controller\AuthController;

$code = $code ?? 500;
$message = $message ?? 'Something went wrong';
$description = $description ?? 'Please try again later or return to the homepage';

$statusMessages = [
    400 => 'Bad Request',
    401 => 'Unauthorized',
    403 => 'Forbidden',
    404 => 'Not Found',
    405 => 'Method Not Allowed',
    409 => 'Conflict',
    422 => 'Unprocessable Entity',
    429 => 'Too Many Requests',
    500 => 'Internal Server Error',
    502 => 'Bad Gateway',
    503 => 'Service Unavailable',
    504 => 'Gateway Timeout',
];

$statusText = $statusMessages[$code] ?? 'Error';
$errorIcon = match ($code) {
    400, 422 => '😕',
    401, 403 => '🔒',
    404 => '🔍',
    429 => '⏳',
    500, 502, 503, 504 => '🔥',
    default => '💥'
};

if ($code === 404) {
    $description = 'The page you are looking for does not exist or has been moved.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error <?= $code ?> — <?= htmlspecialchars($statusText) ?></title>
    <link rel="stylesheet" href="/css/index.css">
    <style>
        .error-page {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: #f8f9fa;
        }
        
        .error-container {
            max-width: 560px;
            width: 100%;
            text-align: center;
            background: #fff;
            border-radius: 16px;
            padding: 60px 48px 48px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }
        
        .error-icon {
            font-size: 72px;
            line-height: 1;
            margin-bottom: 16px;
        }
        
        .error-code {
            font-size: 80px;
            font-weight: 700;
            color: #1a1a1a;
            line-height: 1;
            margin-bottom: 4px;
            letter-spacing: -2px;
        }
        
        .error-status {
            font-size: 20px;
            font-weight: 500;
            color: #6b7280;
            margin-bottom: 16px;
        }
        
        .error-message {
            font-size: 18px;
            font-weight: 400;
            color: #1a1a1a;
            margin-bottom: 8px;
        }
        
        .error-description {
            font-size: 15px;
            color: #9ca3af;
            margin-bottom: 32px;
            line-height: 1.6;
        }
        
        .error-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .error-actions .btn {
            min-width: 140px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .error-details {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #f1f3f5;
            font-size: 13px;
            color: #d1d5db;
        }
        
        @media (max-width: 600px) {
            .error-container {
                padding: 40px 24px 32px;
            }
            
            .error-code {
                font-size: 56px;
            }
            
            .error-icon {
                font-size: 48px;
            }
            
            .error-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .error-actions .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="error-page">
        <div class="error-container">
            <div class="error-icon"><?= $errorIcon ?></div>
            <div class="error-code"><?= $code ?></div>
            <div class="error-status"><?= htmlspecialchars($statusText) ?></div>
            <div class="error-message"><?= htmlspecialchars($message) ?></div>
            <div class="error-description"><?= htmlspecialchars($description) ?></div>
            
            <div class="error-actions">
                <?php if (!empty($_SERVER['HTTP_REFERER'])): ?>
                    <a href="<?= htmlspecialchars($_SERVER['HTTP_REFERER']) ?>" class="btn btn-secondary">
                        ← Go Back
                    </a>
                <?php endif; ?>
                <a href="/" class="btn btn-primary">🏠 Home</a>
                <?php if (!AuthController::isLoggedIn()): ?>
                    <a href="/?action=login" class="btn btn-outline"> Sign In</a>
                <?php endif; ?>
            </div>
            
            <div class="error-details">
                <?php if (isset($_SERVER['REQUEST_URI'])): ?>
                    <?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>