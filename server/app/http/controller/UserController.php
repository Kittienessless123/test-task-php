<?php

namespace Server\App\Http\Controller;

use Server\App\Http\Service\UserService;
use Server\App\Repositories\UserRepository;
use Server\App\Core\Exceptions\HttpException;

class UserController extends BaseController
{
    private UserService $userService;
    
    public function __construct()
    {
        $this->userService = new UserService(new UserRepository());
    }
    
    public function list(): void
    {
        $page = (int) ($_GET['page'] ?? 1);
        $sort = $_GET['sort'] ?? 'id';
        $order = $_GET['order'] ?? 'ASC';
        $perPage = 10;
        
        $users = $this->userService->getPaginatedUsers($page, $perPage, $sort, $order);
        $total = $this->userService->getTotalCount();
        $totalPages = ceil($total / $perPage);
        
        $templatePath = __DIR__ . '/../../../resources/templates/';
        require_once $templatePath . 'header.php';
        require_once $templatePath . 'list.php';
        require_once $templatePath . 'footer.php';
    }
    
    public function view(?string $id): void
    {
        if (!$id) {
            $this->redirect('/?action=list');
            return;
        }
        
        try {
            $user = $this->userService->getUserById($id);
            if (!$user) {
                $_SESSION['error'] = 'User not found';
                $this->redirect('/?action=list');
                return;
            }
            
            $templatePath = __DIR__ . '/../../../resources/templates/';
            require_once $templatePath . 'header.php';
            require_once $templatePath . 'user_view.php';
            require_once $templatePath . 'footer.php';
        } catch (HttpException $e) {
            $_SESSION['error'] = $e->getMessage();
            $this->redirect('/?action=list');
        }
    }

    public function create(): void
    {
        $templatePath = __DIR__ . '/../../../resources/templates/';
        require_once $templatePath . 'header.php';
        require_once $templatePath . 'user_form.php';
        require_once $templatePath . 'footer.php';
    }
    
    public function edit(?string $id): void
    {
        if (!$id) {
            $this->redirect('/?action=list');
            return;
        }
        
        try {
            $user = $this->userService->getUserById($id);
            if (!$user) {
                $_SESSION['error'] = 'User not found';
                $this->redirect('/?action=list');
                return;
            }
            
            $templatePath = __DIR__ . '/../../../resources/templates/';
            require_once $templatePath . 'header.php';
            require_once $templatePath . 'user_form.php';
            require_once $templatePath . 'footer.php';
        } catch (HttpException $e) {
            $_SESSION['error'] = $e->getMessage();
            $this->redirect('/?action=list');
        }
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?action=list');
            return;
        }
        
        $data = [
            'login' => $_POST['login'] ?? '',
            'password' => $_POST['password'] ?? '',
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'gender' => $_POST['gender'] ?? 'other',
            'birth_date' => $_POST['birth_date'] ?? null,
        ];
        
        try {
            $this->userService->createUser($data);
            $_SESSION['success'] = 'User created successfully';
        } catch (HttpException $e) {
            $_SESSION['error'] = $e->getMessage();
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Error creating user: ' . $e->getMessage();
        }
        
        $this->redirect('/?action=list');
    }
    
    public function update(?string $id): void
    {
        if (!$id || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/?action=list');
            return;
        }
        
        $data = [
            'login' => $_POST['login'] ?? '',
            'password' => $_POST['password'] ?? '',
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'gender' => $_POST['gender'] ?? 'other',
            'birth_date' => $_POST['birth_date'] ?? null,
        ];
        
        try {
            $this->userService->updateUser($id, $data);
            $_SESSION['success'] = 'User updated successfully';
        } catch (HttpException $e) {
            $_SESSION['error'] = $e->getMessage();
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Error updating user: ' . $e->getMessage();
        }
        
        $this->redirect('/?action=list');
    }

    public function delete(?string $id): void
    {
        if (!$id) {
            $this->redirect('/?action=list');
            return;
        }
        
        try {
            $this->userService->deleteUser($id);
            $_SESSION['success'] = 'User deleted successfully';
        } catch (HttpException $e) {
            $_SESSION['error'] = $e->getMessage();
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Error deleting user: ' . $e->getMessage();
        }
        
        $this->redirect('/?action=list');
    }
    
    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}