<?php

use Server\App\Repositories\UserRepository;

$repository = new UserRepository();
$page = (int)($_GET['page'] ?? 1);
$sort = $_GET['sort'] ?? 'id';
$order = $_GET['order'] ?? 'ASC';
$perPage = 10;

$users = $repository->findAllWithPagination($page, $perPage, $sort, $order);
$total = $repository->getTotalCount();
$totalPages = ceil($total / $perPage);

$isAdmin = isset($_SESSION['user']) && $_SESSION['user'] === 'admin';

?>

<div class="list-container">
    <div class="list-header">
        <h2>Users</h2>
        <div class="actions">
            <?php if ($isAdmin): ?>
                <button class="btn btn-primary" onclick="openAddModal()">+ Add User</button>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div style="padding: 12px 24px 0;">
            <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div style="padding: 12px 24px 0;">
            <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']) ?></div>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>
                    <a href="/?action=list&sort=id&order=<?= $sort === 'id' && $order === 'ASC' ? 'DESC' : 'ASC' ?>&page=<?= $page ?>">
                        ID <?= $sort === 'id' ? ($order === 'ASC' ? '↑' : '↓') : '' ?>
                    </a>
                </th>
                <th>
                    <a href="/?action=list&sort=login&order=<?= $sort === 'login' && $order === 'ASC' ? 'DESC' : 'ASC' ?>&page=<?= $page ?>">
                        Login <?= $sort === 'login' ? ($order === 'ASC' ? '↑' : '↓') : '' ?>
                    </a>
                </th>
                <th>
                    <a href="/?action=list&sort=first_name&order=<?= $sort === 'first_name' && $order === 'ASC' ? 'DESC' : 'ASC' ?>&page=<?= $page ?>">
                        First Name <?= $sort === 'first_name' ? ($order === 'ASC' ? '↑' : '↓') : '' ?>
                    </a>
                </th>
                <th>
                    <a href="/?action=list&sort=last_name&order=<?= $sort === 'last_name' && $order === 'ASC' ? 'DESC' : 'ASC' ?>&page=<?= $page ?>">
                        Last Name <?= $sort === 'last_name' ? ($order === 'ASC' ? '↑' : '↓') : '' ?>
                    </a>
                </th>
                <th>
                    <a href="/?action=list&sort=gender&order=<?= $sort === 'gender' && $order === 'ASC' ? 'DESC' : 'ASC' ?>&page=<?= $page ?>">
                        Gender <?= $sort === 'gender' ? ($order === 'ASC' ? '↑' : '↓') : '' ?>
                    </a>
                </th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="icon">📭</div>
                            <h3>No users found</h3>
                            <p>Add your first user</p>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user->getId()) ?></td>
                        <td><strong><?= htmlspecialchars($user->getLogin()) ?></strong></td>
                        <td><?= htmlspecialchars($user->getFirstName()) ?></td>
                        <td><?= htmlspecialchars($user->getLastName()) ?></td>
                        <td>
                            <?php $gender = $user->getGender(); ?>
                            <span class="badge badge-<?= $gender === 'female' ? 'female' : ($gender === 'male' ? 'male' : 'other') ?>">
                                <?= ucfirst($gender) ?>
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div class="table-actions" style="justify-content: flex-end;">
                                <button class="btn-icon view" onclick="viewUser('<?= $user->getId() ?>')">View</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <span>Showing <?= (($page - 1) * $perPage) + 1 ?>-<?= min($page * $perPage, $total) ?> of <?= $total ?></span>
            <div class="pages">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="/?action=list&page=<?= $i ?>&sort=<?= $sort ?>&order=<?= $order ?>">
                            <?= $i ?>
                        </a>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>
</div>