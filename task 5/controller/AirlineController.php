<?php

include_once "../connection.php";
include_once "../helper/response.php";

function getAllAirlines()
{
    global $conn;

    try {
        $query = "select * FROM airlines";

        $stmt = $conn->prepare($query);

        $stmt->execute();

        $airline = $stmt->fetchAll(PDO::FETCH_ASSOC);

        response(200, "Success", $airline);
    } catch(PDOException $e){
        response(500, $e->getMessage());
    }
}
function getAirlineById($id)
{
    global $conn;

    try {

        $query = "SELECT * FROM airlines WHERE airline_id = ?";

        $stmt = $conn->prepare($query);

        $stmt->execute([$id]);

        $airline = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$airline){
            response(404, "Airline Not Found");
            return;
        }

        response(200, "Success", $airline);

    } catch(PDOException $e){

        response(500, $e->getMessage());

    }
}
function getAirlineByName($name)
{
    global $conn;

    try{

        $query = "SELECT * FROM airlines WHERE airline_name = ?";

        $stmt = $conn->prepare($query);

        $stmt->execute([$name]);

        $airline = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$airline)
        {
            response(404 , "Airline Not Found");
            return;
        }

        response(200 , "Success" , $airline);

    }catch(PDOException $e){

        response(500 , $e->getMessage());

    }
}
function createAirline()
{
    global $conn;

    $data = json_decode(file_get_contents("php://input"), true);

    if(
        empty($data['airline_name']) ||
        empty($data['address']) ||
        empty($data['contact_person']) ||
        empty($data['phone_number']) ||
        !isset($data['balance'])
    ){
        response(
            422,
            "All Fields Are Required"
        );
        return;
    }

    try{

        $stmt = $conn->prepare(
            "INSERT INTO airlines
            (airline_name, address, contact_person, phone_number, balance)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $data['airline_name'],
            $data['address'],
            $data['contact_person'],
            $data['phone_number'],
            $data['balance']
        ]);

        response(
            200,
            "Airline Created Successfully"
        );

    }catch(PDOException $e){

        response(
            500,
            $e->getMessage()
        );

    }
}
function updateAirline($id)
{
    global $conn;

    $data = json_decode(file_get_contents("php://input"), true);

    try{

        $stmt = $conn->prepare(
            "UPDATE airlines
            SET airline_name = ?,
                address = ?,
                contact_person = ?,
                phone_number = ?,
                balance = ?
            WHERE airline_id = ?"
        );

        $stmt->execute([
            $data['airline_name'],
            $data['address'],
            $data['contact_person'],
            $data['phone_number'],
            $data['balance'],
            $id
        ]);

        response(
            200,
            "Airline Updated Successfully"
        );

    }catch(PDOException $e){

        response(
            500,
            $e->getMessage()
        );

    }
}
function deleteAirline($id)
{
    global $conn;

    try{

        $stmt = $conn->prepare(
            "DELETE FROM airlines
            WHERE airline_id = ?"
        );

        $stmt->execute([$id]);

        response(
            200,
            "Airline Deleted Successfully"
        );

    }catch(PDOException $e){

        response(
            500,
            $e->getMessage()
        );

    }
}


