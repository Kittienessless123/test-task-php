<?php

namespace Server\App\Models;

class User extends Model
{

  public function __construnctor()
  {
    parent::__construnctor();
  }

  private string $login;
  private string $password;
  private string $firstName;
  private string $lastName;
  private string $gender;
  private ?string $birthDate;

  public function getLogin(): ?string
  {
    return $this->login;
  }

  public function getPassword(): ?string
  {
    return $this->password;
  }
  public function getFirstName(): ?string
  {
    return $this->firstName;
  }
  public function getLastName(): ?string
  {
    return $this->lastName;
  }
  public function getGender(): ?string
  {
    return $this->gender;
  }
  public function getBDate(): ?string
  {
    return $this->birthDate;
  }

  public function setLogin(string $login): self
  {
    $this->login = $login;
    return $this;
  }

  public function setPassword(string $password): self
  {
    $this->password = $password;
    return $this;
  }

  public function setFirstName(string $firstName): self
  {
    $this->firstName = $firstName;
    return $this;
  }

  public function setLastName(string $lastName): self
  {
    $this->lastName = $lastName;
    return $this;
  }

  public function setGender(string $gender): self
  {
    $this->gender = $gender;
    return $this;
  }

  public function setBDate(string $birthDate): self
  {
    $this->birthDate = $birthDate;
    return $this;
  }

  public function verifyPassword(string $password): bool
  {
    return password_verify($password, $this->password);
  }
}
