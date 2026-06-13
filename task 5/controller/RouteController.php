<?php

include_once "../connection.php";
include_once "../helper/response.php";

function getAllRoutes()
{
    global $conn;

    try{

        $stmt = $conn->prepare(
            "SELECT * FROM route"
        );

        $stmt->execute();

        $routes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        response(
            200,
            "Routes Retrieved Successfully",
            $routes
        );

    }catch(PDOException $e){

        response(
            500,
            $e->getMessage()
        );

    }
}
function createRoute()
{
    global $conn;

    $data = json_decode(file_get_contents("php://input"), true);

    if(
        empty($data['origin']) ||
        empty($data['destination']) ||
        empty($data['distance']) ||
        empty($data['classification'])
    ){
        response(
            422,
            "All Fields Are Required"
        );

        return;
    }

    try{

        $stmt = $conn->prepare(
            "INSERT INTO route
            (origin,destination,distance,classification)
            VALUES(?,?,?,?)"
        );

        $stmt->execute([
            $data['origin'],
            $data['destination'],
            $data['distance'],
            $data['classification']
        ]);

        response(
            200,
            "Route Created Successfully"
        );

    }catch(PDOException $e){

        response(
            500,
            $e->getMessage()
        );

    }
}
function assignRoute()
{
    global $conn;

    $data = json_decode(file_get_contents("php://input"), true);

    try{

        $stmt = $conn->prepare(
            "INSERT INTO aircraft_route
            (aircraft_id,route_id,departure_datetime,arrival_datetime,passengers_count,ticket_price)
            VALUES(?,?,?,?,?,?)"
        );

        $stmt->execute([
            $data['aircraft_id'],
            $data['route_id'],
            $data['departure_datetime'],
            $data['arrival_datetime'],
            $data['passengers_count'],
            $data['ticket_price']
        ]);

        response(
            200,
            "Route Assigned Successfully"
        );

    }catch(PDOException $e){

        response(
            500,
            $e->getMessage()
        );

    }
}