<?php

include_once "../connection.php";
include_once "../helper/response.php";

function getAllAircraft()
{
    global $conn;

    try{

        $stmt = $conn->prepare(
            "SELECT * FROM aircraft"
        );

        $stmt->execute();

        $aircraft = $stmt->fetchAll(PDO::FETCH_ASSOC);

        response(
            200,
            "Aircraft Retrieved Successfully",
            $aircraft
        );

    }catch(PDOException $e){

        response(
            500,
            $e->getMessage()
        );

    }
}
function createAircraft()
{
    global $conn;

    $data = json_decode(file_get_contents("php://input"), true);

    if(
        empty($data['model']) ||
        empty($data['capacity']) ||
        empty($data['airline_id'])
    ){
        response(
            422,
            "All Fields Are Required"
        );

        return;
    }

    try{

        $stmt = $conn->prepare(
            "INSERT INTO aircraft
            (model,capacity,airline_id)
            VALUES(?,?,?)"
        );

        $stmt->execute([
            $data['model'],
            $data['capacity'],
            $data['airline_id']
        ]);

        response(
            200,
            "Aircraft Created Successfully"
        );

    }catch(PDOException $e){

        response(
            500,
            $e->getMessage()
        );

    }
}