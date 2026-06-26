<?php

namespace Server\App\Models;

abstract class Model
{
  public function __construnctor() {}

  private ?string $id;


  public function getId(): ?string
  {
    return $this->id;
  }
  public function setId(string $id): self
  {
    $this->id = $id;
    return $this;
  }
}
