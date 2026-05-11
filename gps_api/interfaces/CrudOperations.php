<?php

interface CrudOperations {

    public function create($object);

    public function update($object);

    public function delete($object);

    public function findById($id);

    public function getAll();
}