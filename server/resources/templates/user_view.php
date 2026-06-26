<?php
if (!isset($user) || !$user instanceof \Server\App\Models\User) {
    echo '<div class="alert alert-error">Error: User not found</div>';
    return;
}

$genderLabels = [
    'male' => 'Male',
    'female' => 'Female',
    'other' => 'Other'
];
$genderIcon = [
    'male' => '♂',
    'female' => '♀',
    'other' => '⚪'
];
$genderBadge = [
    'male' => 'badge-male',
    'female' => 'badge-female',
    'other' => 'badge-other'
];

$isAdmin = isset($_SESSION['user']) && $_SESSION['user'] === 'admin';

?>

<div class="view-container">
    <div class="view-header">
        <div class="view-header-left">
            <a href="/?action=list" class="btn btn-secondary">
                ← Back to list
            </a>
            <h2>User Information</h2>
        </div>
        <div class="view-header-right">
            <?php if ($isAdmin): ?>
                <a href="/?action=edit&id=<?= $user->getId() ?>" class="btn btn-outline">
                    Edit
                </a>
                <button class="btn btn-danger" onclick="deleteUser('<?= $user->getId() ?>', '<?= htmlspecialchars($user->getLogin()) ?>')">
                    Delete
                </button>
            <?php endif; ?>

        </div>
    </div>

    <div class="view-card">
        <div class="view-avatar">
            <div class="avatar-circle">
                <?= strtoupper(substr($user->getFirstName(), 0, 1) . substr($user->getLastName(), 0, 1)) ?>
            </div>
            <div class="avatar-badge">
                <span class="badge <?= $genderBadge[$user->getGender()] ?? 'badge-other' ?>">
                    <?= $genderIcon[$user->getGender()] ?? '⚪' ?>
                    <?= $genderLabels[$user->getGender()] ?? 'Other' ?>
                </span>
            </div>
        </div>

        <div class="view-info">
            <div class="info-grid">
                <div class="info-item">
                    <label>User ID</label>
                    <span class="info-value">#<?= htmlspecialchars($user->getId()) ?></span>
                </div>
                <div class="info-item">
                    <label>Login</label>
                    <span class="info-value"><strong><?= htmlspecialchars($user->getLogin()) ?></strong></span>
                </div>
                <div class="info-item">
                    <label>First Name</label>
                    <span class="info-value"><?= htmlspecialchars($user->getFirstName()) ?></span>
                </div>
                <div class="info-item">
                    <label>Last Name</label>
                    <span class="info-value"><?= htmlspecialchars($user->getLastName()) ?></span>
                </div>
                <div class="info-item">
                    <label>Gender</label>
                    <span class="info-value">
                        <span class="badge <?= $genderBadge[$user->getGender()] ?? 'badge-other' ?>">
                            <?= $genderIcon[$user->getGender()] ?? '⚪' ?>
                            <?= $genderLabels[$user->getGender()] ?? 'Other' ?>
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <label>Date of Birth</label>
                    <span class="info-value">
                        <?php if ($user->getBDate()): ?>
                            <?= date('d.m.Y', strtotime($user->getBDate())) ?>
                        <?php else: ?>
                            <span class="text-muted">Not specified</span>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .view-container {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        margin: 32px 0;
    }

    .view-header {
        padding: 20px 24px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .view-header-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .view-header-left h2 {
        font-size: 18px;
        font-weight: 600;
        margin: 0;
    }

    .view-header-right {
        display: flex;
        gap: 8px;
    }

    .view-card {
        padding: 32px 24px;
        display: flex;
        gap: 40px;
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .view-avatar {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        min-width: 120px;
    }

    .avatar-circle {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: #1a1a1a;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .avatar-badge .badge {
        font-size: 14px;
        padding: 4px 16px;
    }

    .view-info {
        flex: 1;
        min-width: 280px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px 32px;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .info-item label {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6b7280;
    }

    .info-item .info-value {
        font-size: 15px;
        padding: 6px 0;
    }

    .info-item .info-value a {
        color: #1a1a1a;
        text-decoration: none;
    }

    .info-item .info-value a:hover {
        text-decoration: underline;
    }

    .text-muted {
        color: #6b7280;
        font-size: 13px;
        font-weight: 400;
    }

    .btn {
        padding: 8px 20px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-secondary {
        background: #f1f3f5;
        color: #1a1a1a;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
    }

    .btn-outline {
        background: transparent;
        color: #1a1a1a;
        border: 1px solid #d1d5db;
    }

    .btn-outline:hover {
        background: #f1f3f5;
    }

    .btn-danger {
        background: #dc3545;
        color: #fff;
    }

    .btn-danger:hover {
        background: #c82333;
    }

    .badge {
        display: inline-block;
        padding: 2px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .badge-male {
        background: #e3f0ff;
        color: #0066cc;
    }

    .badge-female {
        background: #fce4ec;
        color: #c62828;
    }

    .badge-other {
        background: #f3e5f5;
        color: #7b1fa2;
    }

    @media (max-width: 768px) {
        .view-header {
            flex-direction: column;
            align-items: stretch;
        }

        .view-header-right {
            justify-content: flex-start;
        }

        .view-card {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>