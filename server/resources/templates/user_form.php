<?php
$isEdit = isset($user) && $user instanceof \Server\App\Models\User;

$action = $isEdit ? '/?action=update&id=' . $user->getId() : '/?action=store';
$title = $isEdit ? 'Edit User' : 'Add User';
$buttonText = $isEdit ? 'Update' : 'Create';
$passwordRequired = $isEdit ? '' : 'required';

$loginValue = $isEdit ? htmlspecialchars($user->getLogin()) : '';
$firstNameValue = $isEdit ? htmlspecialchars($user->getFirstName()) : '';
$lastNameValue = $isEdit ? htmlspecialchars($user->getLastName()) : '';
$birthDateValue = $isEdit ? htmlspecialchars($user->getBDate()) : '';
$genderValue = $isEdit ? $user->getGender() : 'male';
?>

<div class="add-window-container">
    <div class="add-window-wrapper">
        <div class="modal-header">
            <h2><?= $title ?></h2>
            <a href="/?action=list" class="modal-close">&times;</a>
        </div>
        
        <form method="POST" action="<?= $action ?>">
            <div class="modal-body">
                <?php if (isset($_SESSION['form_error'])): ?>
                    <div class="alert alert-error">
                        <?= htmlspecialchars($_SESSION['form_error']) ?>
                        <?php unset($_SESSION['form_error']); ?>
                    </div>
                <?php endif; ?>
                
                <div class="input">
                    <input type="text" name="login" placeholder="Login" value="<?= $loginValue ?>" required>
                </div>
                <div class="input">
                    <input type="password" name="password" placeholder="Password" <?= $passwordRequired ?>>
                    <?php if ($isEdit): ?>
                        <small style="color: #6b7280; font-size: 12px; display: block; margin-top: 4px;">Leave blank to keep current password</small>
                    <?php endif; ?>
                </div>
                <div class="input">
                    <input type="password" name="password_confirmation" placeholder="Confirm Password" <?= $passwordRequired ?>>
                </div>
                <div class="input">
                    <input type="text" name="first_name" placeholder="First Name" value="<?= $firstNameValue ?>" required>
                </div>
                <div class="input">
                    <input type="text" name="last_name" placeholder="Last Name" value="<?= $lastNameValue ?>" required>
                </div>
                <div class="input">
                    <input type="date" name="birth_date" placeholder="Date of Birth" value="<?= $birthDateValue ?>">
                </div>
                
                <div class="gender-box">
                    <h3>Gender</h3>
                    <div class="gender-option">
                        <div class="gender">
                            <input type="radio" id="genderMale" name="gender" value="male" <?= $genderValue === 'male' ? 'checked' : '' ?> required>
                            <label for="genderMale">Male</label>
                        </div>
                        <div class="gender">
                            <input type="radio" id="genderFemale" name="gender" value="female" <?= $genderValue === 'female' ? 'checked' : '' ?>>
                            <label for="genderFemale">Female</label>
                        </div>
                        <div class="gender">
                            <input type="radio" id="genderOther" name="gender" value="other" <?= $genderValue === 'other' ? 'checked' : '' ?>>
                            <label for="genderOther">Prefer not to say</label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <a href="/?action=list" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary"><?= $buttonText ?></button>
            </div>
        </form>
    </div>
</div>

<style>
.add-window-container {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 60vh;
    padding: 20px;
}

.add-window-wrapper {
    background: #fff;
    border-radius: 16px;
    max-width: 480px;
    width: 100%;
    box-shadow: 0 4px 24px rgba(0,0,0,0.06);
    padding: 0 0 20px;
}

.modal-header {
    padding: 20px 24px 12px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h2 {
    font-size: 18px;
    font-weight: 600;
    margin: 0;
}

.modal-close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #6b7280;
    padding: 0 8px;
    transition: color 0.2s;
    text-decoration: none;
}

.modal-close:hover {
    color: #1a1a1a;
}

.modal-body {
    padding: 24px;
}

.modal-body .input {
    margin-bottom: 14px;
}

.modal-body .input input {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s;
    background: #fafbfc;
    box-sizing: border-box;
}

.modal-body .input input:focus {
    outline: none;
    border-color: #1a1a1a;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(26,26,26,0.05);
}

.modal-body .gender-box h3 {
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 10px;
    color: #1a1a1a;
}

.modal-body .gender-option {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.modal-body .gender {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    color: #1a1a1a;
}

.modal-body .gender input[type="radio"] {
    width: 16px;
    height: 16px;
    cursor: pointer;
    accent-color: #1a1a1a;
}

.modal-footer {
    padding: 12px 24px 0;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}

.alert {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 16px;
    font-size: 14px;
}

.alert-error {
    background: #fde8ea;
    color: #a71d2a;
    border: 1px solid #f5c6cb;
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

.btn-primary {
    background: #1a1a1a;
    color: #fff;
}

.btn-primary:hover {
    background: #333;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.btn-secondary {
    background: #f1f3f5;
    color: #1a1a1a;
}

.btn-secondary:hover {
    background: #e5e7eb;
}

@media (max-width: 600px) {
    .add-window-wrapper {
        margin: 10px;
        max-width: 100%;
    }
}
</style>