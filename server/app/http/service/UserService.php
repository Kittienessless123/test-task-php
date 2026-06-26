<?php

namespace Server\App\Http\Service;

use Server\App\Repositories\UserRepository;
use Server\App\Models\User;
use Server\App\Core\Exceptions\HttpException;

class UserService extends BaseService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        parent::__construct($userRepository);
        $this->userRepository = $userRepository;
    }

    public function getAllUsers(): array
    {
        return $this->userRepository->findAll();
    }

    public function getPaginatedUsers(
        int $page = 1,
        int $perPage = 10,
        string $sort = 'id',
        string $order = 'ASC'
    ): array {
        return $this->userRepository->findAllWithPagination($page, $perPage, $sort, $order);
    }

    public function getUserById(string $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    public function getUserByLogin(string $login): ?User
    {
        return $this->userRepository->findByLogin($login);
    }


    public function createUser(array $data): bool
    {
        $this->validateUserData($data);

        if ($this->userRepository->isLoginExists($data['login'])) {
            throw new HttpException(
                HttpException::CONFLICT,
                "A user with login '{$data['login']}' is already exists"
            );
        }


        return $this->userRepository->createUser($data);
    }

    public function updateUser(string $id, array $data): bool
    {
        $user = $this->userRepository->findById($id);
        if (!$user) {
            throw new HttpException(
                HttpException::NOT_FOUND,
                "User with ID '{$id}' was not found"
            );
        }

        $this->validateUserData($data, $id);

        if ($this->userRepository->isLoginExists($data['login'], $id)) {
            throw new HttpException(
                HttpException::CONFLICT,
                "A user with login '{$data['login']}' is already exists"
            );
        }

        return $this->userRepository->updateUser($id, $data);
    }

    public function deleteUser(string $id): bool
    {
        $user = $this->userRepository->findById($id);
        if (!$user) {
            throw new HttpException(
                HttpException::NOT_FOUND,
                "User with ID '{$id}' was not found"
            );
        }

        if ($user->getLogin() === 'admin') {
            throw new HttpException(
                HttpException::FORBIDDEN,
                "Impossible to delete admin"
            );
        }

        return $this->userRepository->delete($id);
    }

    private function validateUserData(array $data, ?string $excludeId = null): void
    {
        if (empty($data['login'])) {
            throw new HttpException(HttpException::BAD_REQUEST, "Login is required");
        }

        if (strlen($data['login']) < 3) {
            throw new HttpException(HttpException::BAD_REQUEST, "Login must have at least 3 chars");
        }

        if (strlen($data['login']) > 50) {
            throw new HttpException(HttpException::BAD_REQUEST, "Login must have max 50 chars");
        }


        if (empty($excludeId) && empty($data['password'])) {
            throw new HttpException(HttpException::BAD_REQUEST, "Password is required");
        }

        if (!empty($data['password']) && strlen($data['password']) < 6) {
            throw new HttpException(HttpException::BAD_REQUEST, "Password must have at least 6 chars");
        }

        if (empty($data['first_name'])) {
            throw new HttpException(HttpException::BAD_REQUEST, "First name is required");
        }

        if (strlen($data['first_name']) > 50) {
            throw new HttpException(HttpException::BAD_REQUEST, "First name must have max 50 chars");
        }

        if (empty($data['last_name'])) {
            throw new HttpException(HttpException::BAD_REQUEST, "Last name is required");
        }

        if (strlen($data['last_name']) > 50) {
            throw new HttpException(HttpException::BAD_REQUEST, "Last name must have max 50 chars");
        }

        if (empty($data['gender'])) {
            throw new HttpException(HttpException::BAD_REQUEST, "Gender is required");
        }

        $allowedGenders = ['male', 'female', 'other'];
        if (!in_array($data['gender'], $allowedGenders)) {
            throw new HttpException(HttpException::BAD_REQUEST, "Incorrect gender");
        }
    }

    public function formatUser(User $user): array
    {
        return [
            'id' => $user->getId(),
            'login' => $user->getLogin(),
            'first_name' => $user->getFirstName(),
            'last_name' => $user->getLastName(),
            'gender' => $user->getGender(),
            'birth_date' => $user->getBDate()
        ];
    }
}
