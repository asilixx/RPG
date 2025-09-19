<?php

function fetchAllClass()
{
	$db = dbConnect();
	$sql = "SELECT * FROM class";
	$query = $db->query($sql);
	$class = $query->fetchAll();
	return $class;
}

function fetchClass($id)
{
	$db = dbConnect();
	$sql = "SELECT * FROM class WHERE id = :id";
	$query = $db->prepare($sql);
	$query->execute([
		"id" => $id
	]);
	return $query->fetch();
}

function addClass($name) {
	$db = dbConnect();
	$sql = "INSERT INTO class (name) VALUES (:name)";
	$query = $db->prepare($sql);
	$query->execute([
		"name" => $name
	]);
}

function editClass($name, $id) {
	$db = dbConnect();
	$sql = "UPDATE class SET name = :name WHERE id = :id";
	$query = $db->prepare($sql);
	$query->execute([
		"name" => $name,
		"id" => $id
	]);
}

function deleteClass($id) {
	$db = dbConnect();
	$sql = "DELETE FROM class WHERE id = :id";
	$query = $db->prepare($sql);
	$query->execute([
		"id" => $id
	]);
}