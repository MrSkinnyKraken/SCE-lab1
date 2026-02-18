<?php

namespace src;

class User
{
    private string $name;

    public function __construct()
    {
    }

    /**
     * @param string $name
     * @return string: the name
     */
    public function getName(): string{

        return $this->name;
    }

    /**
     * @param string $name
     * @return void
     */
    public function setName(string $name): void{
        $this->name = $name;
    }



}